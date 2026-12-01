<?php

namespace Tests\Feature;

use App\Models\Lecturer;
use App\Models\ProgramProfile;
use App\Models\User;
use Database\Seeders\SatuDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TentangKamiPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_panel_hides_center_top_navbar_links_and_shows_only_admin_and_tentang_kami_sidebar_groups(): void
    {
        $this->seed(SatuDataSeeder::class);

        $admin = User::query()->where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('panel.pengguna'))
            ->assertStatus(200)
            ->assertDontSee('id="sd-navbar-proximity-root"', false)
            ->assertDontSee('Kelola Data', false)
            ->assertDontSee('Instrumen Formulir', false)
            ->assertDontSee('Permohonan Data', false)
            ->assertSee('Satu Data Sistem Informasi', false)
            ->assertSee('Administrasi', false)
            ->assertSee('Pengguna &amp; Peran', false)
            ->assertSee('Beranda', false)
            ->assertSee('Profil Prodi', false)
            ->assertSee('Berita &amp; Prestasi', false)
            ->assertSee('Kurikulum', false)
            ->assertDontSee('Konten Portal', false)
            ->assertSee('Tentang Kami', false)
            ->assertSee('Sejarah Prodi', false)
            ->assertSee('Visi dan Misi', false)
            ->assertSee('Dosen Tetap', false)
            ->assertSee('Detail Prodi', false);

        // Public pages still display the center top navbar links
        $this->get(route('beranda'))
            ->assertStatus(200)
            ->assertSee('id="sd-navbar-proximity-root"', false);
    }

    public function test_pengguna_menu_hides_and_protects_wali_data_accounts(): void
    {
        $this->seed(SatuDataSeeder::class);

        $admin = User::query()->where('role', 'admin')->firstOrFail();
        $wali = User::query()->where('role', 'wali')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('panel.pengguna'))
            ->assertStatus(200)
            ->assertDontSee($wali->nim, false)
            ->assertDontSee('?role=wali', false);

        // Admin cannot update or delete wali data accounts
        $this->actingAs($admin)
            ->put(route('panel.pengguna.update', $wali), [
                'name' => 'Changed Name',
                'nim' => $wali->nim,
                'role' => 'produsen',
                'jenis' => 'Dosen',
                'aktif' => '1',
            ])
            ->assertSessionHas('error');

        $this->assertSame('wali', $wali->fresh()->role);

        $this->actingAs($admin)
            ->delete(route('panel.pengguna.destroy', $wali))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('pengguna', ['id' => $wali->id]);
    }

    public function test_non_admin_cannot_access_tentang_kami_panel_routes(): void
    {
        $this->seed(SatuDataSeeder::class);

        $wali = User::query()->where('role', 'wali')->firstOrFail();

        $this->actingAs($wali)->get(route('panel.tentang.sejarah'))->assertStatus(403);
        $this->actingAs($wali)->get(route('panel.tentang.visi-misi'))->assertStatus(403);
        $this->actingAs($wali)->get(route('panel.tentang.dosen'))->assertStatus(403);
        $this->actingAs($wali)->get(route('panel.tentang.detail-prodi'))->assertStatus(403);
    }

    public function test_admin_can_manage_sejarah_visi_misi_detail_prodi_dosen_and_konten_portal(): void
    {
        $this->seed(SatuDataSeeder::class);

        $admin = User::query()->where('role', 'admin')->firstOrFail();

        // 1. Sejarah Prodi
        $this->actingAs($admin)->get(route('panel.tentang.sejarah'))->assertStatus(200);
        $this->actingAs($admin)->put(route('panel.tentang.sejarah.update'), [
            'sejarah' => 'Sejarah baru Program Studi Sistem Informasi UNUSA.',
        ])->assertRedirect(route('panel.tentang.sejarah'));

        $this->assertSame(
            'Sejarah baru Program Studi Sistem Informasi UNUSA.',
            ProgramProfile::query()->firstOrFail()->sejarah
        );

        // 2. Visi dan Misi (Tentang Prodi, Visi, Misi)
        $this->actingAs($admin)->get(route('panel.tentang.visi-misi'))->assertStatus(200);
        $this->actingAs($admin)->put(route('panel.tentang.visi-misi.update'), [
            'deskripsi' => 'Deskripsi terbaru tentang prodi.',
            'visi' => 'Menjadi program studi unggul dan berdaya saing.',
            'misi_text' => "Menyelenggarakan pendidikan berkualitas.\nMengembangkan riset terapan.",
        ])->assertRedirect(route('panel.tentang.visi-misi'));

        $profil = ProgramProfile::query()->firstOrFail();
        $this->assertSame('Deskripsi terbaru tentang prodi.', $profil->deskripsi);
        $this->assertSame('Menjadi program studi unggul dan berdaya saing.', $profil->visi);
        $this->assertSame(['Menyelenggarakan pendidikan berkualitas.', 'Mengembangkan riset terapan.'], $profil->misi);

        // 3. Detail Prodi
        $this->actingAs($admin)->get(route('panel.tentang.detail-prodi'))->assertStatus(200);
        $this->actingAs($admin)->put(route('panel.tentang.detail-prodi.update'), [
            'program' => 'S1 Sistem Informasi',
            'gelar' => 'S.Kom.',
            'durasi' => '8 Semester',
            'fakultas' => 'Fakultas Ekonomi Bisnis dan Teknologi Digital',
            'alamat' => 'Jl. Jemursari No. 57 Surabaya',
            'email' => 'si@unusa.ac.id',
            'telp' => '031-8479070',
            'syarat' => 'Lulusan SMA/SMK/MA sederajat.',
            'fasilitas' => 'Lab Sistem Informasi & Jaringan.',
        ])->assertRedirect(route('panel.tentang.detail-prodi'));

        $profil->refresh();
        $this->assertSame('si@unusa.ac.id', $profil->email);
        $this->assertSame('S.Kom.', $profil->gelar);

        // 4. Dosen Tetap CRUD (NIDN/NPP fleksibel + lampiran foto manual)
        Storage::fake('local');
        $this->actingAs($admin)->get(route('panel.tentang.dosen'))->assertStatus(200);

        $this->actingAs($admin)->post(route('panel.tentang.dosen.store'), [
            'nama' => 'Dr. Ahmad Fauzi, S.Kom., M.Kom.',
            'nidn' => 'NPP-202401',
            'pendidikan' => 'S3',
            'jabatan' => 'Lektor',
            'bidang' => 'Tata Kelola TI',
            'email' => 'ahmad@unusa.ac.id',
            'foto_file' => UploadedFile::fake()->image('dosen.jpg'),
        ])->assertRedirect(route('panel.tentang.dosen'));

        $lecturer = Lecturer::query()->where('nidn', 'NPP-202401')->firstOrFail();
        $this->assertNotNull($lecturer->foto);
        $this->assertStringStartsWith('/dosen-media/', $lecturer->foto);

        $this->actingAs($admin)->put(route('panel.tentang.dosen.update', $lecturer), [
            'nama' => 'Dr. Ahmad Fauzi, M.Kom.',
            'nidn' => '0712345678',
            'pendidikan' => 'S3',
            'jabatan' => 'Lektor Kepala',
            'bidang' => 'Arsitektur Enterprise',
        ])->assertRedirect(route('panel.tentang.dosen'));

        $this->assertSame('Lektor Kepala', $lecturer->fresh()->jabatan);
        $this->assertNotNull($lecturer->fresh()->foto);

        $this->actingAs($admin)->delete(route('panel.tentang.dosen.destroy', $lecturer))
            ->assertRedirect(route('panel.tentang.dosen'));

        $this->assertDatabaseMissing('dosen', ['id' => $lecturer->id]);

        // 5. Konten Portal (no dosen tab, combined Berita & Prestasi, Profil Prodi matches Beranda)
        $this->actingAs($admin)->get(route('panel.konten'))
            ->assertStatus(200)
            ->assertSee('Berita &amp; Prestasi', false)
            ->assertDontSee('tab=dosen', false);

        $this->actingAs($admin)->put(route('panel.konten.profil.update'), [
            'deskripsi' => 'Profil prodi beranda.',
            'akreditasi' => 'Unggul',
            'visi' => 'Visi beranda.',
            'misi_text' => "Misi 1\nMisi 2",
        ])->assertRedirect(route('panel.konten', ['tab' => 'profil']));

        $this->assertSame('Unggul', $profil->fresh()->akreditasi);
    }
}
