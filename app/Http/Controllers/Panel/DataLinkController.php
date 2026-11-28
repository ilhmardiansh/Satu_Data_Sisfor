<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\DataLink;
use App\Support\CodeGenerator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DataLinkController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $periode = (string) $request->query('periode', 'all');
        $akses = (string) $request->query('akses', 'all');
        $tahun = trim((string) $request->query('tahun', 'all'));
        $kategori = (string) $request->query('kategori', 'all');

        $query = DataLink::query()
            ->with(['category', 'creator'])
            ->orderByDesc('tahun')
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        if (array_key_exists($periode, DataLink::PERIOD_CATEGORIES)) {
            $query->where('kategori_periode', $periode);
        } else {
            $periode = 'all';
        }

        if (array_key_exists($akses, DataLink::ACCESS_LEVELS)) {
            $query->where('tipe_akses', $akses);
        } else {
            $akses = 'all';
        }

        if ($tahun !== '' && $tahun !== 'all' && preg_match('/^\d{4}$/', $tahun) === 1) {
            $query->where('tahun', (int) $tahun);
        } else {
            $tahun = 'all';
        }

        if ($kategori !== '' && $kategori !== 'all') {
            $query->whereHas('category', fn ($sub) => $sub->where('code', $kategori));
        } else {
            $kategori = 'all';
        }

        if ($q !== '') {
            $like = '%'.strtolower($q).'%';
            $query->where(function ($sub) use ($like): void {
                $sub->whereRaw('LOWER(judul) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(code) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(COALESCE(deskripsi, \'\')) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(COALESCE(tautan_url, \'\')) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(COALESCE(label_periode, \'\')) LIKE ?', [$like]);
            });
        }

        $items = $query->paginate(12)->withQueryString();
        $categories = Category::query()->orderBy('id')->get();

        $periodCountsRaw = DataLink::query()
            ->selectRaw('kategori_periode, COUNT(*) as total')
            ->groupBy('kategori_periode')
            ->pluck('total', 'kategori_periode')
            ->all();

        $periodStats = [
            'total' => (int) array_sum($periodCountsRaw),
            'tahunan' => (int) ($periodCountsRaw['tahunan'] ?? 0),
            'semester' => (int) ($periodCountsRaw['semester'] ?? 0),
            'bulanan' => (int) ($periodCountsRaw['bulanan'] ?? 0),
            'triwulan' => (int) ($periodCountsRaw['triwulan'] ?? 0),
        ];

        $accessCountsRaw = DataLink::query()
            ->selectRaw('tipe_akses, COUNT(*) as total')
            ->groupBy('tipe_akses')
            ->pluck('total', 'tipe_akses')
            ->all();

        $accessStats = [
            'publik' => (int) ($accessCountsRaw['publik'] ?? 0),
            'terbatas' => (int) ($accessCountsRaw['terbatas'] ?? 0),
            'private' => (int) ($accessCountsRaw['private'] ?? 0),
        ];

        $currentYear = (int) date('Y');
        $dbYears = DataLink::query()->distinct()->pluck('tahun')->map(fn ($y): int => (int) $y);
        $years = collect(range($currentYear + 1, min(2020, $dbYears->min() ?? $currentYear)))
            ->merge($dbYears)
            ->unique()
            ->sortDesc()
            ->values();

        $periodCategories = DataLink::PERIOD_CATEGORIES;
        $accessLevels = DataLink::ACCESS_LEVELS;

        return view('panel.tautan', compact(
            'items',
            'categories',
            'years',
            'periodStats',
            'accessStats',
            'periodCategories',
            'accessLevels',
            'q',
            'periode',
            'akses',
            'tahun',
            'kategori'
        ));
    }

    public function create(Request $request): View
    {
        $categories = Category::query()->orderBy('id')->get();
        $mode = 'create';
        $dataLink = null;
        $preselectedPeriod = (string) $request->query('periode', '');
        if (! array_key_exists($preselectedPeriod, DataLink::PERIOD_CATEGORIES)) {
            $preselectedPeriod = 'tahunan';
        }

        return view('panel.tautan-form', [
            'mode' => $mode,
            'dataLink' => $dataLink,
            'categories' => $categories,
            'preselectedPeriod' => $preselectedPeriod,
            'periodCategories' => DataLink::PERIOD_CATEGORIES,
            'accessLevels' => DataLink::ACCESS_LEVELS,
            'semesterOptions' => DataLink::SEMESTER_OPTIONS,
            'quarterOptions' => DataLink::QUARTER_OPTIONS,
            'monthOptions' => DataLink::MONTH_OPTIONS,
        ]);
    }

    public function edit(DataLink $dataLink): View
    {
        $categories = Category::query()->orderBy('id')->get();

        return view('panel.tautan-form', [
            'mode' => 'edit',
            'dataLink' => $dataLink,
            'categories' => $categories,
            'preselectedPeriod' => $dataLink->kategori_periode,
            'periodCategories' => DataLink::PERIOD_CATEGORIES,
            'accessLevels' => DataLink::ACCESS_LEVELS,
            'semesterOptions' => DataLink::SEMESTER_OPTIONS,
            'quarterOptions' => DataLink::QUARTER_OPTIONS,
            'monthOptions' => DataLink::MONTH_OPTIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $tautanUrl = trim($validated['tautan_url']);

        $labelPeriode = $this->resolvePeriodLabel(
            $validated['kategori_periode'],
            (int) $validated['tahun'],
            $validated['label_periode'] ?? null
        );

        $item = DataLink::create([
            'code' => CodeGenerator::next('TD', 'tautan_data'),
            'id_kategori' => $validated['id_kategori'] ?? null,
            'judul' => trim($validated['judul']),
            'deskripsi' => trim((string) ($validated['deskripsi'] ?? '')) ?: null,
            'kategori_periode' => $validated['kategori_periode'],
            'tahun' => (int) $validated['tahun'],
            'label_periode' => $labelPeriode,
            'tautan_url' => $tautanUrl,
            'nama_platform' => DataLink::detectPlatform($tautanUrl),
            'tipe_akses' => $validated['tipe_akses'],
            'catatan_akses' => trim((string) ($validated['catatan_akses'] ?? '')) ?: null,
            'dibuat_oleh' => $request->user()->id,
        ]);

        return redirect()->route('panel.tautan')
            ->with('success', "Arsip data “{$item->judul}” ({$item->code}) berhasil disimpan dengan akses {$item->accessLabel()}.");
    }

    public function update(Request $request, DataLink $dataLink): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $tautanUrl = trim($validated['tautan_url']);

        $labelPeriode = $this->resolvePeriodLabel(
            $validated['kategori_periode'],
            (int) $validated['tahun'],
            $validated['label_periode'] ?? null
        );

        $dataLink->update([
            'id_kategori' => $validated['id_kategori'] ?? null,
            'judul' => trim($validated['judul']),
            'deskripsi' => trim((string) ($validated['deskripsi'] ?? '')) ?: null,
            'kategori_periode' => $validated['kategori_periode'],
            'tahun' => (int) $validated['tahun'],
            'label_periode' => $labelPeriode,
            'tautan_url' => $tautanUrl,
            'nama_platform' => DataLink::detectPlatform($tautanUrl),
            'tipe_akses' => $validated['tipe_akses'],
            'catatan_akses' => trim((string) ($validated['catatan_akses'] ?? '')) ?: null,
        ]);

        return redirect()->route('panel.tautan')
            ->with('success', "Perubahan pada arsip data “{$dataLink->judul}” berhasil disimpan.");
    }

    public function updateAccess(Request $request, DataLink $dataLink): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'tipe_akses' => ['required', Rule::in(array_keys(DataLink::ACCESS_LEVELS))],
            'catatan_akses' => ['nullable', 'string', 'max:255'],
        ]);

        $payload = ['tipe_akses' => $validated['tipe_akses']];
        if ($request->has('catatan_akses')) {
            $payload['catatan_akses'] = trim((string) $validated['catatan_akses']) ?: null;
        }

        $dataLink->update($payload);
        $label = $dataLink->accessLabel();

        if ($request->expectsJson()) {
            return response()->json([
                'tipe_akses' => $dataLink->tipe_akses,
                'label' => $label,
                'message' => "Akses “{$dataLink->judul}” diubah menjadi {$label}.",
            ]);
        }

        return back()->with('success', "Akses “{$dataLink->judul}” diubah menjadi {$label}.");
    }

    public function open(Request $request, DataLink $dataLink): RedirectResponse
    {
        if (! $dataLink->hasLink()) {
            abort(404, 'Tautan arsip data tidak ditemukan.');
        }

        if (! $dataLink->isAccessibleBy($request->user())) {
            $msg = $dataLink->tipe_akses === 'terbatas'
                ? 'Arsip data berstatus Terbatas hanya dapat diakses oleh pengguna terdaftar.'
                : 'Arsip data berstatus Private hanya dapat diakses oleh Wali Data dan Admin.';
            abort(403, $msg);
        }

        return redirect()->away((string) $dataLink->tautan_url);
    }

    public function destroy(DataLink $dataLink): RedirectResponse
    {
        $title = $dataLink->judul;
        $dataLink->delete();

        return redirect()->route('panel.tautan')
            ->with('success', "Arsip data “{$title}” berhasil dihapus.");
    }

    /**
     * @return array<string, mixed>
     */
    protected function validatePayload(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'id_kategori' => ['nullable', 'integer', 'exists:kategori,id'],
            'kategori_periode' => ['required', Rule::in(array_keys(DataLink::PERIOD_CATEGORIES))],
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'label_periode' => ['nullable', 'string', 'max:60'],
            'tautan_url' => ['required', 'url:http,https', 'max:1000'],
            'tipe_akses' => ['required', Rule::in(array_keys(DataLink::ACCESS_LEVELS))],
            'catatan_akses' => ['nullable', 'string', 'max:255'],
        ], [
            'judul.required' => 'Judul data wajib diisi.',
            'kategori_periode.required' => 'Pilih kategori periode data (Tahunan, Setiap Semester, Bulanan, atau Triwulan).',
            'tahun.required' => 'Tahun data wajib diisi.',
            'tautan_url.required' => 'Tautan / Link URL wajib diisi.',
            'tautan_url.url' => 'Tautan URL harus berupa alamat web valid yang diawali http:// atau https://.',
            'tipe_akses.required' => 'Pilih tingkat akses data (Publik, Terbatas, atau Private).',
        ]);
    }

    protected function resolvePeriodLabel(string $periodCategory, int $tahun, ?string $rawLabel): string
    {
        $clean = trim((string) $rawLabel);

        return match ($periodCategory) {
            'tahunan' => $clean !== '' ? $clean : "Tahun {$tahun}",
            'semester' => in_array($clean, DataLink::SEMESTER_OPTIONS, true) ? $clean : DataLink::SEMESTER_OPTIONS[0],
            'triwulan' => in_array($clean, DataLink::QUARTER_OPTIONS, true) ? $clean : DataLink::QUARTER_OPTIONS[0],
            'bulanan' => in_array($clean, DataLink::MONTH_OPTIONS, true) ? $clean : DataLink::MONTH_OPTIONS[0],
            default => $clean !== '' ? $clean : (string) $tahun,
        };
    }
}
