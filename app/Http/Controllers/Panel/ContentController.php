<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Course;
use App\Models\Lecturer;
use App\Models\NewsArticle;
use App\Models\ProgramProfile;
use App\Support\CodeGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function index(Request $request): View
    {
        $tab = (string) $request->query('tab', 'profil');
        if ($tab === 'prestasi') {
            $tab = 'berita';
        }
        if (! in_array($tab, ['profil', 'berita', 'kurikulum'], true)) {
            $tab = 'profil';
        }

        $profil = ProgramProfile::query()->first();
        $achievements = Achievement::query()->orderByDesc('tahun')->orderBy('id')->get();
        $news = NewsArticle::query()->orderByDesc('created_at')->orderBy('id')->get();
        $courses = Course::query()->orderByDesc('tahun')->orderBy('semester')->orderBy('kode_mk')->get();

        $newsTags = NewsArticle::TAGS;
        $tingkatOptions = Achievement::TINGKAT_OPTIONS;

        return view('panel.konten', compact(
            'tab',
            'profil',
            'achievements',
            'news',
            'courses',
            'newsTags',
            'tingkatOptions'
        ));
    }

    public function updateProfil(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'akreditasi' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'visi' => ['required', 'string'],
            'misi_text' => ['required', 'string'],
        ], [
            'akreditasi.required' => 'Akreditasi wajib diisi.',
            'deskripsi.required' => 'Deskripsi singkat program studi wajib diisi.',
            'visi.required' => 'Visi program studi wajib diisi.',
            'misi_text.required' => 'Misi program studi wajib diisi.',
        ]);

        $misi = array_values(array_filter(
            array_map('trim', preg_split('/\r?\n/', $validated['misi_text']) ?: [])
        ));

        $payload = [
            'akreditasi' => trim($validated['akreditasi']),
            'deskripsi_prodi' => trim($validated['deskripsi']),
            'visi_misi' => [
                'visi' => trim($validated['visi']),
                'misi' => $misi,
            ],
            'dikelola_oleh' => $request->user()->id,
        ];

        $this->upsertProfile($payload);

        return redirect()->route('panel.konten', ['tab' => 'profil'])
            ->with('success', 'Profil prodi diperbarui di beranda.');
    }

    public function sejarah(): View
    {
        $profil = ProgramProfile::query()->first();

        return view('panel.tentang.sejarah', compact('profil'));
    }

    public function updateSejarah(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sejarah' => ['nullable', 'string'],
        ]);

        $this->upsertProfile([
            'sejarah' => trim((string) ($validated['sejarah'] ?? '')) ?: null,
            'dikelola_oleh' => $request->user()->id,
        ]);

        return redirect()->route('panel.tentang.sejarah')
            ->with('success', 'Sejarah program studi berhasil diperbarui.');
    }

    public function visiMisi(): View
    {
        $profil = ProgramProfile::query()->first();

        return view('panel.tentang.visi-misi', compact('profil'));
    }

    public function updateVisiMisi(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'deskripsi' => ['required', 'string'],
            'visi' => ['required', 'string'],
            'misi_text' => ['required', 'string'],
        ], [
            'deskripsi.required' => 'Deskripsi singkat program studi wajib diisi.',
            'visi.required' => 'Visi program studi wajib diisi.',
            'misi_text.required' => 'Misi program studi wajib diisi.',
        ]);

        $misi = array_values(array_filter(
            array_map('trim', preg_split('/\r?\n/', $validated['misi_text']) ?: [])
        ));

        $this->upsertProfile([
            'deskripsi_prodi' => trim($validated['deskripsi']),
            'visi_misi' => [
                'visi' => trim($validated['visi']),
                'misi' => $misi,
            ],
            'dikelola_oleh' => $request->user()->id,
        ]);

        return redirect()->route('panel.tentang.visi-misi')
            ->with('success', 'Visi dan misi program studi berhasil diperbarui.');
    }

    public function dosen(): View
    {
        $lecturers = Lecturer::query()->orderBy('urutan')->orderBy('id')->get();
        $jabatanOptions = Lecturer::JABATAN_OPTIONS;
        $pendidikanOptions = Lecturer::PENDIDIKAN_OPTIONS;

        return view('panel.tentang.dosen', compact('lecturers', 'jabatanOptions', 'pendidikanOptions'));
    }

    public function detail(): View
    {
        $profil = ProgramProfile::query()->first();

        return view('panel.tentang.detail', compact('profil'));
    }

    public function updateDetail(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'program' => ['nullable', 'string', 'max:150'],
            'gelar' => ['nullable', 'string', 'max:150'],
            'durasi' => ['nullable', 'string', 'max:150'],
            'fakultas' => ['nullable', 'string', 'max:200'],
            'email' => ['required', 'email', 'max:150'],
            'telp' => ['nullable', 'string', 'max:50'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'syarat' => ['nullable', 'string'],
            'fasilitas' => ['nullable', 'string'],
        ], [
            'email.required' => 'Email resmi wajib diisi.',
            'email.email' => 'Format email resmi tidak valid.',
        ]);

        $this->upsertProfile([
            'nama_prodi' => trim((string) ($validated['program'] ?? '')) ?: null,
            'gelar' => trim((string) ($validated['gelar'] ?? '')) ?: null,
            'durasi_studi' => trim((string) ($validated['durasi'] ?? '')) ?: null,
            'fakultas' => trim((string) ($validated['fakultas'] ?? '')) ?: null,
            'kontak' => [
                'email' => trim($validated['email']),
                'telp' => trim((string) ($validated['telp'] ?? '')) ?: null,
            ],
            'lokasi_kampus' => trim((string) ($validated['alamat'] ?? '')) ?: null,
            'persyaratan' => trim((string) ($validated['syarat'] ?? '')) ?: null,
            'fasilitas' => trim((string) ($validated['fasilitas'] ?? '')) ?: null,
            'dikelola_oleh' => $request->user()->id,
        ]);

        return redirect()->route('panel.tentang.detail')
            ->with('success', 'Detail program studi berhasil diperbarui.');
    }

    public function storeLecturer(Request $request): RedirectResponse
    {
        $data = $this->validateLecturer($request);
        $maxOrder = (int) Lecturer::query()->max('urutan');

        Lecturer::create([
            'code' => CodeGenerator::next('D', 'dosen'),
            ...$data,
            'urutan' => $maxOrder + 1,
            'dikelola_oleh' => $request->user()->id,
        ]);

        return $this->lecturerRedirect($request, 'Data dosen disimpan.');
    }

    public function updateLecturer(Request $request, Lecturer $lecturer): RedirectResponse
    {
        $lecturer->update([
            ...$this->validateLecturer($request, $lecturer),
            'dikelola_oleh' => $request->user()->id,
        ]);

        return $this->lecturerRedirect($request, 'Data dosen disimpan.');
    }

    public function destroyLecturer(Request $request, Lecturer $lecturer): RedirectResponse
    {
        $this->deleteLocalUpload($lecturer->jalur_foto, 'dosen');
        $lecturer->delete();

        return $this->lecturerRedirect($request, 'Dosen dihapus.');
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function upsertProfile(array $payload): void
    {
        $profil = ProgramProfile::query()->first();
        if ($profil) {
            $profil->perbaruiProfil($payload);
        } else {
            ProgramProfile::create($payload);
        }
    }

    private function lecturerRedirect(Request $request, string $message): RedirectResponse
    {
        return redirect()->route('panel.tentang.dosen')->with('success', $message);
    }

    public function storeAchievement(Request $request): RedirectResponse
    {
        $data = $this->validateAchievement($request);

        Achievement::create([
            'code' => CodeGenerator::next('P', 'prestasi'),
            ...$data,
            'dikelola_oleh' => $request->user()->id,
        ]);

        return redirect()->route('panel.konten', ['tab' => 'berita'])
            ->with('success', 'Prestasi disimpan.');
    }

    public function updateAchievement(Request $request, Achievement $achievement): RedirectResponse
    {
        $achievement->update([
            ...$this->validateAchievement($request, $achievement),
            'dikelola_oleh' => $request->user()->id,
        ]);

        return redirect()->route('panel.konten', ['tab' => 'berita'])
            ->with('success', 'Prestasi disimpan.');
    }

    public function destroyAchievement(Achievement $achievement): RedirectResponse
    {
        $this->deleteLocalUpload($achievement->jalur_gambar, 'prestasi');
        $achievement->delete();

        return redirect()->route('panel.konten', ['tab' => 'berita'])
            ->with('success', 'Prestasi dihapus.');
    }

    public function storeNews(Request $request): RedirectResponse
    {
        $data = $this->validateNews($request);

        NewsArticle::create([
            'code' => CodeGenerator::next('B', 'berita'),
            ...$data,
            'dikelola_oleh' => $request->user()->id,
        ]);

        return redirect()->route('panel.konten', ['tab' => 'berita'])
            ->with('success', 'Berita disimpan dan tampil di Beranda & Berita.');
    }

    public function updateNews(Request $request, NewsArticle $newsArticle): RedirectResponse
    {
        $newsArticle->update([
            ...$this->validateNews($request, $newsArticle),
            'dikelola_oleh' => $request->user()->id,
        ]);

        return redirect()->route('panel.konten', ['tab' => 'berita'])
            ->with('success', 'Berita disimpan dan tampil di Beranda & Berita.');
    }

    public function destroyNews(NewsArticle $newsArticle): RedirectResponse
    {
        $this->deleteLocalUpload($newsArticle->jalur_gambar, 'berita');
        $newsArticle->delete();

        return redirect()->route('panel.konten', ['tab' => 'berita'])
            ->with('success', 'Konten dihapus.');
    }

    public function storeCourse(Request $request): RedirectResponse
    {
        $data = $this->validateCourse($request);

        Course::create([
            'code' => CodeGenerator::next('MK', 'kurikulum'),
            ...$data,
            'dikelola_oleh' => $request->user()->id,
        ]);

        return redirect()->route('panel.konten', ['tab' => 'kurikulum'])
            ->with('success', 'Mata kuliah disimpan.');
    }

    public function updateCourse(Request $request, Course $course): RedirectResponse
    {
        $course->update([
            ...$this->validateCourse($request, $course),
            'dikelola_oleh' => $request->user()->id,
        ]);

        return redirect()->route('panel.konten', ['tab' => 'kurikulum'])
            ->with('success', 'Mata kuliah disimpan.');
    }

    public function destroyCourse(Course $course): RedirectResponse
    {
        $course->delete();

        return redirect()->route('panel.konten', ['tab' => 'kurikulum'])
            ->with('success', 'Konten dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validateLecturer(Request $request, ?Lecturer $lecturer = null): array
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:200'],
            'nidn' => ['required', 'string', 'max:40'],
            'pendidikan' => ['required', Rule::in(Lecturer::PENDIDIKAN_OPTIONS)],
            'jabatan' => ['required', Rule::in(Lecturer::JABATAN_OPTIONS)],
            'bidang' => ['required', 'string', 'max:150'],
            'foto_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_foto' => ['nullable', 'boolean'],
            'email' => ['nullable', 'email', 'max:150'],
            'mata_kuliah' => ['nullable', 'string', 'max:500'],
            'profil' => ['nullable', 'string', 'max:2000'],
        ], [
            'nidn.required' => 'NIDN / NPP wajib diisi.',
            'nidn.max' => 'NIDN / NPP maksimal 40 karakter.',
            'foto_file.image' => 'Lampiran foto harus berupa gambar.',
            'foto_file.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto_file.max' => 'Ukuran foto maksimal 2 MB.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $jalurFoto = $this->resolveUploadedImage($request, 'foto_file', 'dosen', $lecturer?->jalur_foto, $request->boolean('remove_foto'));

        return [
            'nama' => trim($validated['nama']),
            'nidn' => trim($validated['nidn']),
            'pendidikan' => $validated['pendidikan'],
            'jabatan' => $validated['jabatan'],
            'bidang' => trim($validated['bidang']),
            'jalur_foto' => $jalurFoto,
            'email' => trim((string) ($validated['email'] ?? '')) ?: null,
            'mata_kuliah' => trim((string) ($validated['mata_kuliah'] ?? '')) ?: null,
            'profil' => trim((string) ($validated['profil'] ?? '')) ?: null,
        ];
    }

    private function resolveUploadedImage(Request $request, string $inputName, string $folder, ?string $currentPath, bool $remove): ?string
    {
        $path = $currentPath;

        if ($remove) {
            $this->deleteLocalUpload($path, $folder);
            $path = null;
        }

        if ($request->hasFile($inputName)) {
            $this->deleteLocalUpload($path, $folder);
            $file = $request->file($inputName);
            $dir = public_path('uploads/'.$folder);
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = $folder.'-'.uniqid('', true).'.'.$ext;
            $file->move($dir, $filename);
            $path = '/uploads/'.$folder.'/'.$filename;
        }

        return $path;
    }

    private function deleteLocalUpload(?string $path, string $folder): void
    {
        $prefix = '/uploads/'.$folder.'/';
        if (! $path || ! str_starts_with($path, $prefix)) {
            return;
        }

        $fullPath = public_path(ltrim($path, '/'));
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    /**
     * @return array<string, mixed>
     */
    protected function validateAchievement(Request $request, ?Achievement $achievement = null): array
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'nama' => ['required', 'string', 'max:200'],
            'tingkat' => ['required', Rule::in(Achievement::TINGKAT_OPTIONS)],
            'peringkat' => ['required', 'string', 'max:100'],
            'tahun' => ['required', 'digits:4'],
            'foto_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_foto' => ['nullable', 'boolean'],
        ], [
            'tahun.digits' => 'Tahun 4 digit.',
            'foto_file.image' => 'Lampiran foto harus berupa gambar.',
            'foto_file.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto_file.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $jalurGambar = $this->resolveUploadedImage($request, 'foto_file', 'prestasi', $achievement?->jalur_gambar, $request->boolean('remove_foto'));

        return [
            'judul' => trim($validated['judul']),
            'nama_peraih' => trim($validated['nama']),
            'tingkat' => $validated['tingkat'],
            'peringkat' => trim($validated['peringkat']),
            'tahun' => (int) $validated['tahun'],
            'jalur_gambar' => $jalurGambar,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function validateNews(Request $request, ?NewsArticle $newsArticle = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'badge' => ['required', Rule::in(NewsArticle::TAGS)],
            'corner' => ['nullable', 'string', 'max:60'],
            'date_label' => ['required', 'string', 'max:60'],
            'author' => ['required', 'string', 'max:150'],
            'read_minutes' => ['required', 'integer', 'min:1'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'excerpt' => ['required', 'string', 'max:600'],
            'body_text' => ['required', 'string'],
        ], [
            'read_minutes.min' => 'Masukkan menit bulat positif.',
            'image_file.image' => 'Lampiran gambar cover harus berupa gambar.',
            'image_file.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image_file.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $author = trim($validated['author']);
        $paragraphs = array_values(array_filter(
            array_map('trim', preg_split('/\r?\n\s*\r?\n/', $validated['body_text']) ?: [])
        ));

        $jalurGambar = $this->resolveUploadedImage($request, 'image_file', 'berita', $newsArticle?->jalur_gambar, $request->boolean('remove_image'));

        return [
            'judul' => trim($validated['title']),
            'kategori_badge' => $validated['badge'],
            'label_pojok' => trim((string) ($validated['corner'] ?? '')) ?: null,
            'label_tanggal' => trim($validated['date_label']),
            'tanggal_publikasi' => now()->toDateString(),
            'penulis' => $author,
            'inisial_penulis' => NewsArticle::makeInitials($author),
            'menit_baca' => (int) $validated['read_minutes'],
            'jalur_gambar' => $jalurGambar,
            'ringkasan' => trim($validated['excerpt']),
            'isi_berita' => $paragraphs,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function validateCourse(Request $request, ?Course $ignore = null): array
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:30'],
            'nama' => ['required', 'string', 'max:200'],
            'tahun' => ['required', 'digits:4'],
            'semester' => ['required', 'integer', 'between:1,8'],
            'sks' => ['required', 'integer', 'between:1,12'],
            'pilihan' => ['nullable', 'boolean'],
        ], [
            'tahun.digits' => 'Tahun harus 4 digit.',
            'semester.between' => 'Semester harus 1–8.',
            'sks.between' => 'SKS harus bilangan bulat 1–12.',
        ]);

        $kode = trim($validated['kode']);
        $tahun = (string) $validated['tahun'];

        $duplicate = Course::query()
            ->where('tahun', $tahun)
            ->whereRaw('LOWER(kode_mk) = ?', [strtolower($kode)])
            ->when($ignore, fn ($q) => $q->where('id', '!=', $ignore->id))
            ->exists();

        if ($duplicate) {
            return back()->withInput()->withErrors([
                'kode' => 'Kode mata kuliah sudah ada pada tahun kurikulum ini.',
            ])->throwResponse();
        }

        return [
            'kode_mk' => $kode,
            'nama_mk' => trim($validated['nama']),
            'tahun' => $tahun,
            'semester' => (int) $validated['semester'],
            'sks' => (int) $validated['sks'],
            'pilihan' => $request->boolean('pilihan'),
        ];
    }
}
