<?php

namespace App\Http\Controllers;

use App\Http\Middleware\EnsureRequesterToken;
use App\Models\Category;
use App\Models\DataLink;
use App\Models\DataRequest;
use App\Models\Dataset;
use App\Services\SpreadsheetExportService;
use App\Support\CodeGenerator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class DatasetController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $requesterToken = $this->requesterToken($request);
        $sessionRequestCodes = (array) $request->session()->get('my_request_codes', []);

        $archiveLinksCollection = DataLink::query()
            ->with('category')
            ->orderByDesc('tahun')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $archiveCountsByCat = $archiveLinksCollection
            ->filter(fn (DataLink $l): bool => $l->id_kategori !== null)
            ->groupBy('id_kategori')
            ->map(fn ($items): int => $items->count())
            ->all();

        $categories = Category::query()
            ->withCount(['datasets' => fn ($q) => $q->where('status_publikasi', 'terpublikasi')])
            ->orderBy('id')
            ->get()
            ->map(fn (Category $cat): array => [
                'code' => $cat->code,
                'name' => $cat->nama_kategori,
                'desc' => $cat->deskripsi,
                'count' => (int) $cat->datasets_count + (int) ($archiveCountsByCat[$cat->id] ?? 0),
                'datasetCount' => (int) $cat->datasets_count,
                'archiveCount' => (int) ($archiveCountsByCat[$cat->id] ?? 0),
            ])
            ->values()
            ->all();

        $datasetsCollection = Dataset::published()
            ->with(['category', 'sourceForm'])
            ->orderByDesc('tahun')
            ->orderBy('id')
            ->get();

        $requestsQuery = DataRequest::query()->with('dataset');
        $requestsQuery->where(function ($query) use ($user, $requesterToken, $sessionRequestCodes): void {
            if ($user) {
                $query->orWhere('diajukan_oleh', $user->id);
            }
            if ($requesterToken !== '') {
                $query->orWhere('session_token', $requesterToken);
            }
            if (! empty($sessionRequestCodes)) {
                $query->orWhereIn('code', $sessionRequestCodes);
            }
        });

        $requests = ($user || $requesterToken !== '' || ! empty($sessionRequestCodes))
            ? $requestsQuery->orderByDesc('waktu_pengajuan')->get()
            : collect();

        $myRequests = $requests->map(fn (DataRequest $req): array => [
            'id' => $req->code,
            'datasetId' => $req->dataset?->code ?? '',
            'nama' => $req->nama_pemohon,
            'email' => $req->email_pemohon,
            'instansi' => $req->instansi_pemohon ?? '',
            'statusPemohon' => $req->status_pemohon ?? '',
            'tujuan' => $req->tujuan,
            'suratNama' => $req->surat_permohonan_nama,
            'suratSize' => $req->letterSizeFormatted(),
            'status' => $req->status,
            'note' => $req->catatan_konfirmasi,
            'at' => $req->waktu_pengajuan?->toIso8601String() ?? '',
        ])->values()->all();

        $allDatasets = $datasetsCollection->map(function (Dataset $d) use ($user, $requesterToken, $sessionRequestCodes): array {
            $accessible = $d->isAccessibleBy($user, $requesterToken, $sessionRequestCodes);

            return [
                'id' => $d->code,
                'tahun' => $d->tahun,
                'periode' => $d->periode,
                'periodCategory' => (string) ($d->kategori_periode ?: 'semester'),
                'periodCategoryLabel' => $d->periodCategoryLabel(),
                'kategori' => $d->category?->code ?? '',
                'access' => $d->tipe_akses,
                'accessible' => $accessible,
                'title' => $d->judul,
                'desc' => $d->deskripsi ?? '',
                'updated' => $d->label_diperbarui ?? ($d->updated_at?->locale('id')->translatedFormat('j M Y') ?? ''),
                'format' => $d->format,
                'cols' => $d->kolom ?? [],
                'rowCount' => count($d->baris ?? []),
                'sourceFormCode' => $d->sourceForm?->code,
                'sourceFormTitle' => $d->sourceForm?->judul,
                'buildMode' => $d->konfigurasi_sumber['mode'] ?? null,
                'preprocessingAt' => $d->sourceForm?->waktu_diproses?->locale('id')->translatedFormat('j M Y'),
                'previewUrl' => route('dataset.preview', $d->code),
                'previewPageUrl' => route('dataset.pratinjau', $d->code),
                'requestPageUrl' => route('dataset.ajukan', $d->code),
                'csvUrl' => route('dataset.download', [$d->code, 'csv']),
                'xlsxUrl' => route('dataset.download', [$d->code, 'xlsx']),
                'requestUrl' => route('dataset.request', $d->code),
            ];
        })->values()->all();

        $archiveLinks = $archiveLinksCollection->map(function (DataLink $link) use ($user): array {
            $accessible = $link->isAccessibleBy($user);

            return [
                'id' => $link->code,
                'title' => $link->judul,
                'desc' => $link->deskripsi ?? '',
                'kategori' => $link->category?->code ?? '',
                'kategoriName' => $link->category?->nama_kategori ?? 'Umum',
                'periodCategory' => $link->kategori_periode,
                'periodCategoryLabel' => $link->periodCategoryLabel(),
                'labelPeriode' => $link->label_periode ?? '',
                'tahun' => (string) $link->tahun,
                'platform' => $link->nama_platform ?: 'Tautan Eksternal',
                'access' => $link->tipe_akses,
                'accessLabel' => $link->accessLabel(),
                'accessNote' => $link->catatan_akses ?? '',
                'accessible' => $accessible,
                'openUrl' => $accessible && $link->hasLink() ? route('arsip-data.open', $link->code) : null,
                'rawUrl' => $accessible && $link->hasLink() ? $link->tautan_url : null,
                'updated' => $link->updated_at?->locale('id')->translatedFormat('j M Y') ?? '',
            ];
        })->values()->all();

        $years = $datasetsCollection->pluck('tahun')
            ->merge($archiveLinksCollection->pluck('tahun')->map(fn ($y): string => (string) $y))
            ->unique()
            ->sortDesc()
            ->values()
            ->all();

        $kategori = (string) $request->query('kategori', 'all');
        $access = (string) $request->query('access', 'all');
        $tahun = (string) $request->query('tahun', 'all');
        $periode = (string) $request->query('periode', 'all');
        $archivePeriodCategories = DataLink::PERIOD_CATEGORIES;
        $archivePeriod = (string) $request->query('kategori_periode', $request->query('periode_arsip', 'all'));
        if ($archivePeriod !== 'all' && ! array_key_exists($archivePeriod, $archivePeriodCategories)) {
            $archivePeriod = 'all';
        }
        $sourceTab = (string) $request->query('sumber', 'all');
        if (! in_array($sourceTab, ['all', 'dataset', 'arsip'], true)) {
            $sourceTab = 'all';
        }
        $format = (string) $request->query('format', 'all');
        $group = (string) $request->query('group', 'none');
        $q = trim((string) $request->query('q', ''));
        $purposes = DataRequest::PURPOSES;
        $requesterTypes = DataRequest::REQUESTER_TYPES;
        $isAuthenticated = $user !== null;

        return view('pages.dataset', compact(
            'allDatasets',
            'archiveLinks',
            'archivePeriodCategories',
            'archivePeriod',
            'sourceTab',
            'isAuthenticated',
            'categories',
            'years',
            'myRequests',
            'kategori',
            'access',
            'tahun',
            'periode',
            'format',
            'group',
            'q',
            'purposes',
            'requesterTypes'
        ));
    }

    public function showPreviewPage(Request $request, Dataset $dataset): View|RedirectResponse
    {
        if (! $dataset->isPublished()) {
            abort(403, 'Dataset ini masih berstatus draft.');
        }

        $user = $request->user();
        $requesterToken = $this->requesterToken($request);
        $sessionRequestCodes = (array) $request->session()->get('my_request_codes', []);

        if (! $dataset->isAccessibleBy($user, $requesterToken, $sessionRequestCodes)) {
            return redirect()->route('dataset.ajukan', $dataset->code)
                ->with('info', 'Dataset berstatus Private memerlukan persetujuan permohonan akses terlebih dahulu.');
        }

        $dataset->loadMissing(['category', 'sourceForm']);

        $cols = array_values(array_map('strval', $dataset->kolom ?? []));
        $rows = array_values($dataset->baris ?? []);
        $updatedLabel = $dataset->label_diperbarui
            ?? ($dataset->updated_at?->locale('id')->translatedFormat('j M Y') ?? '');

        return view('pages.dataset-pratinjau', compact(
            'dataset',
            'cols',
            'rows',
            'updatedLabel'
        ));
    }

    public function showRequestPage(Request $request, Dataset $dataset): View
    {
        if (! $dataset->isPublished()) {
            abort(403, 'Dataset ini masih berstatus draft.');
        }

        $dataset->loadMissing(['category', 'sourceForm']);
        $user = $request->user();
        $requesterToken = $this->requesterToken($request);
        $sessionRequestCodes = (array) $request->session()->get('my_request_codes', []);
        $accessible = $dataset->isAccessibleBy($user, $requesterToken, $sessionRequestCodes);

        $myLatestRequest = null;
        if ($user || $requesterToken !== '' || ! empty($sessionRequestCodes)) {
            $myLatestRequest = DataRequest::query()
                ->where('id_dataset', $dataset->id)
                ->where(function ($query) use ($user, $requesterToken, $sessionRequestCodes): void {
                    if ($user) {
                        $query->orWhere('diajukan_oleh', $user->id);
                    }
                    if ($requesterToken !== '') {
                        $query->orWhere('session_token', $requesterToken);
                    }
                    if (! empty($sessionRequestCodes)) {
                        $query->orWhereIn('code', $sessionRequestCodes);
                    }
                })
                ->orderByDesc('waktu_pengajuan')
                ->first();
        }

        $purposes = DataRequest::PURPOSES;
        $requesterTypes = DataRequest::REQUESTER_TYPES;
        $updatedLabel = $dataset->label_diperbarui
            ?? ($dataset->updated_at?->locale('id')->translatedFormat('j M Y') ?? '');
        $showReapplyForm = $request->boolean('ulang');

        return view('pages.dataset-ajukan', compact(
            'dataset',
            'accessible',
            'myLatestRequest',
            'purposes',
            'requesterTypes',
            'updatedLabel',
            'showReapplyForm'
        ));
    }

    public function preview(Request $request, Dataset $dataset): JsonResponse
    {
        $user = $request->user();
        $requesterToken = $this->requesterToken($request);
        $sessionRequestCodes = (array) $request->session()->get('my_request_codes', []);

        if (! $dataset->isAccessibleBy($user, $requesterToken, $sessionRequestCodes)) {
            return response()->json([
                'message' => 'Dataset private hanya dapat diakses setelah permohonan disetujui Wali Data.',
            ], 403);
        }

        $dataset->loadMissing('category');

        return response()->json([
            'id' => $dataset->code,
            'title' => $dataset->judul,
            'desc' => $dataset->deskripsi ?? '',
            'category' => $dataset->category?->nama_kategori ?? '',
            'access' => $dataset->tipe_akses,
            'updated' => $dataset->label_diperbarui ?? ($dataset->updated_at?->locale('id')->translatedFormat('j M Y') ?? ''),
            'format' => $dataset->format,
            'cols' => $dataset->kolom ?? [],
            'rows' => $dataset->baris ?? [],
            'csvUrl' => route('dataset.download', [$dataset->code, 'csv']),
            'xlsxUrl' => route('dataset.download', [$dataset->code, 'xlsx']),
        ]);
    }

    public function download(
        Request $request,
        Dataset $dataset,
        string $format,
        SpreadsheetExportService $exporter
    ): Response {
        $user = $request->user();
        $requesterToken = $this->requesterToken($request);
        $sessionRequestCodes = (array) $request->session()->get('my_request_codes', []);

        if (! $dataset->isAccessibleBy($user, $requesterToken, $sessionRequestCodes)) {
            abort(403, 'Anda tidak memiliki akses untuk mengunduh dataset ini.');
        }

        $fmt = strtolower($format);
        if ($fmt === 'csv') {
            return $exporter->downloadCsv($dataset->judul, $dataset->kolom ?? [], $dataset->baris ?? []);
        }

        if ($fmt === 'xlsx') {
            return $exporter->downloadXlsx($dataset->judul, $dataset->kolom ?? [], $dataset->baris ?? []);
        }

        abort(404);
    }

    public function storeRequest(Request $request, Dataset $dataset): JsonResponse|RedirectResponse
    {
        if (! $dataset->isPublished()) {
            abort(403, 'Dataset ini masih berstatus draft.');
        }

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'hp' => ['required', 'regex:/^0\d{9,13}$/'],
            'nim' => ['required', 'string', 'max:50'],
            'instansi' => ['required_if:require_letter,1', 'nullable', 'string', 'max:180'],
            'status_pemohon' => ['nullable', 'string', 'max:60'],
            'tujuan' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string', 'max:2000'],
            'surat_permohonan' => ['required_if:require_letter,1', 'nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
            'pernyataan' => ['accepted_if:require_letter,1'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email aktif wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'hp.required' => 'Nomor HP wajib diisi.',
            'hp.regex' => 'Nomor HP diawali 0, 10-14 digit.',
            'nim.required' => 'Nomor induk / identitas wajib diisi.',
            'instansi.required_if' => 'Asal instansi atau program studi wajib diisi.',
            'tujuan.required' => 'Tujuan penggunaan data wajib dipilih.',
            'deskripsi.required' => 'Uraian kebutuhan data wajib diisi.',
            'surat_permohonan.required_if' => 'Surat permohonan resmi wajib dilampirkan.',
            'surat_permohonan.file' => 'Lampiran surat permohonan tidak valid.',
            'surat_permohonan.mimes' => 'Format surat harus PDF, DOC, DOCX, JPG, atau PNG.',
            'surat_permohonan.max' => 'Ukuran surat permohonan maksimal 5 MB.',
            'pernyataan.accepted_if' => 'Centang pernyataan komitmen penggunaan data.',
        ]);

        $requesterToken = $this->requesterToken($request);
        $code = CodeGenerator::next('R', 'permohonan_data');

        $letterPath = null;
        $letterName = null;
        $letterSize = null;

        if ($request->hasFile('surat_permohonan')) {
            $file = $request->file('surat_permohonan');
            $ext = strtolower((string) $file->getClientOriginalExtension());
            $origName = Str::limit(basename((string) $file->getClientOriginalName()), 190, '');
            $baseSlug = Str::slug(pathinfo($origName, PATHINFO_FILENAME)) ?: 'surat-permohonan';
            $safeFilename = "{$code}-{$baseSlug}.{$ext}";
            $letterPath = $file->storeAs("permohonan-surat/{$code}", $safeFilename, 'local');
            $letterName = $origName !== '' ? $origName : $safeFilename;
            $letterSize = (int) ($file->getSize() ?: 0);
        }

        $instansi = trim((string) ($validated['instansi'] ?? ''));
        $statusPemohon = trim((string) ($validated['status_pemohon'] ?? ''));

        $dataRequest = DataRequest::create([
            'code' => $code,
            'id_dataset' => $dataset->id,
            'diajukan_oleh' => Auth::id(),
            'session_token' => $requesterToken !== '' ? $requesterToken : null,
            'nama_pemohon' => trim($validated['nama']),
            'email_pemohon' => trim($validated['email']),
            'hp_pemohon' => trim($validated['hp']),
            'nim_pemohon' => trim($validated['nim']),
            'instansi_pemohon' => $instansi !== '' ? $instansi : null,
            'status_pemohon' => $statusPemohon !== '' ? $statusPemohon : null,
            'tujuan' => trim($validated['tujuan']),
            'alasan' => trim($validated['deskripsi']),
            'surat_permohonan_path' => $letterPath,
            'surat_permohonan_nama' => $letterName,
            'surat_permohonan_size' => $letterSize,
            'status' => 'menunggu',
            'waktu_pengajuan' => now(),
        ]);

        $codes = (array) $request->session()->get('my_request_codes', []);
        $codes[] = $code;
        $request->session()->put('my_request_codes', array_values(array_unique($codes)));

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Permohonan berhasil dikirim.',
                'request' => [
                    'id' => $dataRequest->code,
                    'datasetId' => $dataset->code,
                    'nama' => $dataRequest->nama_pemohon,
                    'email' => $dataRequest->email_pemohon,
                    'instansi' => $dataRequest->instansi_pemohon ?? '',
                    'statusPemohon' => $dataRequest->status_pemohon ?? '',
                    'tujuan' => $dataRequest->tujuan,
                    'suratNama' => $dataRequest->surat_permohonan_nama,
                    'suratSize' => $dataRequest->letterSizeFormatted(),
                    'status' => $dataRequest->status,
                    'note' => $dataRequest->catatan_konfirmasi,
                    'at' => $dataRequest->waktu_pengajuan?->toIso8601String() ?? '',
                ],
            ], 201);
        }

        return redirect()->route('dataset.ajukan', $dataset->code)
            ->with('request_sent_code', $code)
            ->with('success', "Permohonan {$code} berhasil dikirim.");
    }

    protected function requesterToken(Request $request): string
    {
        return (string) (
            $request->attributes->get('requester_token')
            ?? $request->cookie(EnsureRequesterToken::COOKIE_NAME, '')
        );
    }
}
