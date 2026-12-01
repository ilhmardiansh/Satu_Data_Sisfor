<?php

namespace Tests\Feature;

use App\Models\Lecturer;
use App\Models\ProgramProfile;
use App\Models\User;
use Database\Seeders\SatuDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminTentangKamiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SatuDataSeeder::class);
    }

    public function test_admin_panel_hides_middle_top_nav_links_and_shows_only_administrasi_and_tentang_kami_in_sidebar(): void
    {
        $admin = User::query()->withRole('admin')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('panel.konten'));

        $response->assertStatus(200);

        // Top navbar: middle links removed, left brand & right language/profile preserved
        $response->assertDontSee('id="sd-navbar-proximity-root"', false);
        $response->assertSee('Satu Data Sistem Informasi', false);
        $response->assertSee('UNUSA', false);
        $response->assertSee(route('lang.switch', 'id'), false);
        $response->assertSee(route('lang.switch', 'en'), false);
        $response->assertSee('Admin', false);

        // Sidebar: Menu (Ringkasan), Administrasi, Beranda & Tentang Kami groups
        $response->assertSee('Menu', false);
        $response->assertSee('Ringkasan', false);
        $response->assertSee('Administrasi', false);
        $response->assertSee('Pengguna &amp; Peran', false);
        $response->assertDontSee('Konten Portal', false);

        $response->assertSee('Beranda', false);
        $response->assertSee('Profil Prodi', false);
        $response->assertSee('Berita &amp; Prestasi', false);
        $response->assertSee('Kurikulum', false);

        $response->assertSee('Tentang Kami', false);
        $response->assertSee('Sejarah Prodi', false);
        $response->assertSee('Visi dan Misi', false);
        $response->assertSee('Dosen Tetap', false);
        $response->assertSee('Detail Prodi', false);

        $response->assertDontSee('Kelola Data', false);
        $response->assertDontSee('Instrumen Formulir', false);
        $response->assertDontSee('Permohonan Data', false);
        $response->assertDontSee('&amp;amp;', false);

        // Public page still keeps the middle top navbar links with Tentang kami right after Beranda
        $berandaRes = $this->get(route('beranda'));
        $berandaRes->assertStatus(200);
        $berandaRes->assertSee('id="sd-navbar-proximity-root"', false);
        $berandaRes->assertSee('Berita Prodi', false);
        $berandaRes->assertDontSee('id="prestasi"', false);
        $berandaRes->assertDontSee('#prestasi', false);
        $html = $berandaRes->getContent();
        $this->assertLessThan(
            strpos($html, 'Dashboard'),
            strpos($html, 'Tentang kami')
        );
    }

    public function test_non_admin_cannot_access_tentang_kami_admin_pages(): void
    {
        $wali = User::query()->withRole('wali')->firstOrFail();

        foreach ([
            route('panel.tentang.sejarah'),
            route('panel.tentang.visi-misi'),
            route('panel.tentang.dosen'),
            route('panel.tentang.detail'),
        ] as $url) {
            $this->actingAs($wali)->get($url)->assertStatus(403);
        }
    }

    public function test_admin_can_view_and_update_sejarah_visi_misi_and_detail_prodi(): void
    {
        $admin = User::query()->withRole('admin')->firstOrFail();

        $this->actingAs($admin)->get(route('panel.tentang.sejarah'))->assertStatus(200);
        $this->actingAs($admin)->put(route('panel.tentang.sejarah.update'), [
            'sejarah' => 'Sejarah baru Program Studi Sistem Informasi UNUSA.',
        ])->assertRedirect(route('panel.tentang.sejarah'));

        $this->assertSame(
            'Sejarah baru Program Studi Sistem Informasi UNUSA.',
            ProgramProfile::query()->firstOrFail()->sejarah
        );

        $this->actingAs($admin)->get(route('panel.tentang.visi-misi'))->assertStatus(200);
        $this->actingAs($admin)->put(route('panel.tentang.visi-misi.update'), [
            'deskripsi' => 'Deskripsi terbaru prodi.',
            'visi' => 'Menjadi program studi unggul.',
            'misi_text' => "Misi pertama\nMisi kedua",
        ])->assertRedirect(route('panel.tentang.visi-misi'));

        $profil = ProgramProfile::query()->firstOrFail()->fresh();
        $this->assertSame('Deskripsi terbaru prodi.', $profil->deskripsi);
        $this->assertSame('Menjadi program studi unggul.', $profil->visi);
        $this->assertSame(['Misi pertama', 'Misi kedua'], $profil->misi);

        $this->actingAs($admin)->get(route('panel.tentang.detail'))->assertStatus(200);
        $this->actingAs($admin)->put(route('panel.tentang.detail.update'), [
            'program' => 'S1 Sistem Informasi',
            'gelar' => 'S.Kom.',
            'durasi' => '8 Semester',
            'fakultas' => 'FEBT Digital',
            'email' => 'si@unusa.ac.id',
            'telp' => '(031) 8291920',
            'alamat' => 'Kampus B UNUSA',
            'syarat' => 'Lulus SMA/SMK/MA',
            'fasilitas' => 'Lab Komputer Terpadu',
        ])->assertRedirect(route('panel.tentang.detail'));

        $profil->refresh();
        $this->assertSame('S.Kom.', $profil->gelar);
        $this->assertSame('Lab Komputer Terpadu', $profil->fasilitas);
    }

    public function test_pengguna_menu_hides_wali_data_and_prevents_role_change(): void
    {
        $admin = User::query()->withRole('admin')->firstOrFail();
        $wali = User::query()->withRole('wali')->firstOrFail();
        $produsen = User::query()->withRole('produsen')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('panel.pengguna'));
        $response->assertStatus(200);
        $response->assertDontSee($wali->name, false);
        $response->assertDontSee($wali->code, false);
        $response->assertDontSee('role=wali', false);
        $response->assertSee($produsen->nim, false);
        $response->assertSee('Jenis Produsen Data', false);

        // Cannot assign wali or admin role when creating
        $this->actingAs($admin)->post(route('panel.pengguna.store'), [
            'name' => 'Test User',
            'nim' => '99999999',
            'role' => 'admin',
            'jenis' => 'Mahasiswa',
            'password' => 'secret123',
            'aktif' => '1',
        ])->assertSessionHasErrors('role');

        // Cannot update or delete existing wali data account
        $this->actingAs($admin)->put(route('panel.pengguna.update', $wali->id), [
            'name' => 'Wali Edited',
            'nim' => $wali->nim,
            'role' => 'admin',
            'aktif' => '1',
        ])->assertSessionHas('error');
        $this->assertSame('wali', $wali->fresh()->role);

        $this->actingAs($admin)->delete(route('panel.pengguna.destroy', $wali->id))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('pengguna', ['id' => $wali->id]);
    }

    public function test_konten_portal_excludes_dosen_combines_berita_prestasi_and_syncs_profil_prodi(): void
    {
        $admin = User::query()->withRole('admin')->firstOrFail();

        $profilRes = $this->actingAs($admin)->get(route('panel.konten', ['tab' => 'profil']));
        $profilRes->assertStatus(200);
        $profilRes->assertDontSee('?tab=dosen', false);
        $profilRes->assertDontSee('?tab=prestasi', false);
        $profilRes->assertSee('Berita &amp; Prestasi', false);

        $this->actingAs($admin)->put(route('panel.konten.profil.update'), [
            'akreditasi' => 'Unggul',
            'deskripsi' => 'Deskripsi beranda terbaru.',
            'visi' => 'Visi beranda terbaru.',
            'misi_text' => "Misi A\nMisi B",
        ])->assertRedirect(route('panel.konten', ['tab' => 'profil']));

        $profil = ProgramProfile::query()->firstOrFail()->fresh();
        $this->assertSame('Unggul', $profil->akreditasi);
        $this->assertSame('Deskripsi beranda terbaru.', $profil->deskripsi);

        $beritaPrestasiRes = $this->actingAs($admin)->get(route('panel.konten', ['tab' => 'berita']));
        $beritaPrestasiRes->assertStatus(200);
        $beritaPrestasiRes->assertSee('Berita Prodi', false);
        $beritaPrestasiRes->assertSee('Prestasi Mahasiswa &amp; Dosen', false);
        $beritaPrestasiRes->assertSee('Lampiran Gambar Cover', false);
        $beritaPrestasiRes->assertSee('Lampiran Foto Prestasi', false);

        $kurikulumRes = $this->actingAs($admin)->get(route('panel.konten', ['tab' => 'kurikulum']));
        $kurikulumRes->assertStatus(200);
        $kurikulumRes->assertSee('Cari kode atau nama mata kuliah...', false);
        $kurikulumRes->assertSee('Semua Semester', false);

        // Upload image for berita & prestasi
        $this->actingAs($admin)->post(route('panel.konten.berita.store'), [
            'title' => 'Berita Upload Test',
            'badge' => 'Kegiatan',
            'date_label' => '1 Des 2026',
            'author' => 'Admin',
            'read_minutes' => 3,
            'image_file' => UploadedFile::fake()->image('cover.jpg'),
            'excerpt' => 'Ringkasan berita.',
            'body_text' => 'Paragraf berita.',
        ])->assertRedirect(route('panel.konten', ['tab' => 'berita']));

        $this->actingAs($admin)->post(route('panel.konten.prestasi.store'), [
            'judul' => 'Juara 1 Hackathon',
            'nama' => 'Tim SI UNUSA',
            'tingkat' => 'Nasional',
            'peringkat' => 'Juara 1',
            'tahun' => '2026',
            'foto_file' => UploadedFile::fake()->image('prestasi.jpg'),
        ])->assertRedirect(route('panel.konten', ['tab' => 'berita']));
    }

    public function test_admin_ringkasan_shows_admin_dashboard_and_login_hides_demo_accounts(): void
    {
        $admin = User::query()->withRole('admin')->firstOrFail();

        $ringkasan = $this->actingAs($admin)->get(route('panel.ringkasan'));
        $ringkasan->assertStatus(200);
        $ringkasan->assertSee('Kelola Pengguna', false);
        $ringkasan->assertSee('Produsen Data', false);
        $ringkasan->assertSee('Dosen Tetap', false);
        $ringkasan->assertSee('Mata Kuliah Kurikulum', false);
        $ringkasan->assertSee('Kelengkapan Informasi Prodi', false);
        $ringkasan->assertDontSee('Antrean Pre-processing', false);
        $ringkasan->assertDontSee('Buat formulir baru', false);

        auth()->logout();
        $login = $this->get(route('login'));
        $login->assertStatus(200);
        $login->assertDontSee('Akun bawaan sistem', false);
        $login->assertDontSee('admin123', false);
        $login->assertDontSee('wali123', false);
    }

    public function test_admin_can_crud_dosen_tetap_from_tentang_dosen_page(): void
    {
        $admin = User::query()->withRole('admin')->firstOrFail();

        $this->actingAs($admin)->get(route('panel.tentang.dosen'))->assertStatus(200);

        $this->actingAs($admin)->post(route('panel.konten.dosen.store'), [
            'redirect_to' => 'tentang.dosen',
            'nama' => 'Dr. Ahmad Fauzi, M.Kom.',
            'nidn' => '123456',
            'pendidikan' => 'S3',
            'jabatan' => 'Lektor',
            'bidang' => 'Data Science',
            'email' => 'ahmad@unusa.ac.id',
            'foto_file' => UploadedFile::fake()->image('dosen.jpg'),
        ])->assertRedirect(route('panel.tentang.dosen'));

        $lecturer = Lecturer::query()->where('nidn', '123456')->firstOrFail();
        $this->assertSame('Dr. Ahmad Fauzi, M.Kom.', $lecturer->nama);
        $this->assertStringStartsWith('/uploads/dosen/', (string) $lecturer->jalur_foto);

        $this->actingAs($admin)->put(route('panel.konten.dosen.update', $lecturer->id), [
            'redirect_to' => 'tentang.dosen',
            'nama' => 'Dr. Ahmad Fauzi, S.Kom., M.Kom.',
            'nidn' => '0712345678',
            'pendidikan' => 'S3',
            'jabatan' => 'Lektor Kepala',
            'bidang' => 'Artificial Intelligence',
            'email' => 'ahmad@unusa.ac.id',
        ])->assertRedirect(route('panel.tentang.dosen'));

        $this->assertSame('Lektor Kepala', $lecturer->fresh()->jabatan);
        $this->assertStringStartsWith('/uploads/dosen/', (string) $lecturer->fresh()->jalur_foto);

        $this->actingAs($admin)
            ->from(route('panel.tentang.dosen'))
            ->delete(route('panel.konten.dosen.destroy', $lecturer->id))
            ->assertRedirect(route('panel.tentang.dosen'));

        $this->assertDatabaseMissing('dosen', ['id' => $lecturer->id]);
    }
}
