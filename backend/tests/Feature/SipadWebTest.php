<?php

namespace Tests\Feature;

use App\Enums\JenisPermintaan;
use App\Enums\Prioritas;
use App\Enums\StatusPermintaan;
use App\Models\Permintaan;
use App\Models\RiwayatStatus;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use LogicException;
use Tests\TestCase;

class SipadWebTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_semua_akun_seeder_dapat_login_dan_akun_nonaktif_ditolak(): void
    {
        $accounts = [
            ['admin', 'Admin#2026'],
            ['dev1', 'Dev#2026'],
            ['dev2', 'Dev#2026'],
            ['operator.dinas', 'Operator#2026'],
            ['operator.kecamatan', 'Operator#2026'],
        ];

        foreach ($accounts as [$username, $password]) {
            $res = $this->post('/login', [
                'username' => $username,
                'password' => $password,
            ]);
            $res->assertRedirect('/dashboard');
            $this->post('/logout');
        }

        $user = User::where('username', 'operator.dinas')->firstOrFail();
        $user->update(['is_active' => false]);

        $resInactive = $this->post('/login', [
            'username' => 'operator.dinas',
            'password' => 'Operator#2026',
        ]);
        $resInactive->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_alur_end_to_end_operator_admin_developer_berhasil(): void
    {
        Storage::fake('local');

        $opDinas = User::where('username', 'operator.dinas')->firstOrFail();
        $admin = User::where('username', 'admin')->firstOrFail();
        $dev1 = User::where('username', 'dev1')->firstOrFail();

        // 1. Operator mengajukan permintaan + lampiran PDF valid
        $this->actingAs($opDinas)->post('/permintaan', [
            'judul' => 'Sistem Informasi Pengaduan Warga',
            'jenis' => JenisPermintaan::AplikasiBaru->value,
            'deskripsi' => 'Aplikasi untuk menampung laporan dan aspirasi masyarakat secara terpusat.',
            'target_selesai' => now()->addDays(14)->toDateString(),
            'lampiran' => [
                UploadedFile::fake()->create('tor.pdf', 500, 'application/pdf'),
            ],
        ])->assertRedirect();

        $tiket = Permintaan::where('judul', 'Sistem Informasi Pengaduan Warga')->firstOrFail();
        $this->assertSame(StatusPermintaan::Diajukan, $tiket->status);
        $this->assertStringStartsWith('REQ-'.now()->format('Y').'-', $tiket->kode_tiket);
        $this->assertCount(1, $tiket->lampiran);

        // 2. Admin verifikasi via AJAX
        $this->actingAs($admin)->postJson("/permintaan/{$tiket->id}/transisi", [
            'ke_status' => 'diverifikasi',
        ])->assertOk()->assertJsonPath('data.status', 'diverifikasi');

        // 3. Admin setujui + tugaskan dev1 + prioritas tinggi
        $this->actingAs($admin)->postJson("/permintaan/{$tiket->id}/transisi", [
            'ke_status' => 'disetujui',
            'developer_id' => $dev1->id,
            'prioritas' => Prioritas::Tinggi->value,
        ])->assertOk()->assertJsonPath('data.status', 'disetujui');

        // 4. Developer mulai kerjakan
        $this->actingAs($dev1)->postJson("/permintaan/{$tiket->id}/transisi", [
            'ke_status' => 'dikerjakan',
        ])->assertOk()->assertJsonPath('data.status', 'dikerjakan');

        // 5. Developer selesaikan dengan catatan wajib
        $this->actingAs($dev1)->postJson("/permintaan/{$tiket->id}/transisi", [
            'ke_status' => 'selesai',
            'catatan' => 'Modul selesai diuji coba dan siap rilis.',
        ])->assertOk()->assertJsonPath('data.status', 'selesai');

        $this->assertSame(5, $tiket->riwayatStatus()->count());
    }

    public function test_transisi_tidak_sah_ditolak_422(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $tiket = Permintaan::where('status', StatusPermintaan::Diajukan->value)->firstOrFail();

        $this->actingAs($admin)->postJson("/permintaan/{$tiket->id}/transisi", [
            'ke_status' => 'selesai',
            'catatan' => 'Coba lompat status',
        ])->assertStatus(422);
    }

    public function test_aktor_salah_peran_atau_developer_lain_mendapat_403(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $opDinas = User::where('username', 'operator.dinas')->firstOrFail();
        $dev1 = User::where('username', 'dev1')->firstOrFail();
        $dev2 = User::where('username', 'dev2')->firstOrFail();

        $tiketDiajukan = Permintaan::where('status', StatusPermintaan::Diajukan->value)->firstOrFail();
        $tiketDisetujuiDev1 = Permintaan::where('status', StatusPermintaan::Disetujui->value)
            ->where('developer_id', $dev1->id)
            ->firstOrFail();

        // Operator tidak boleh verifikasi
        $this->actingAs($opDinas)->postJson("/permintaan/{$tiketDiajukan->id}/transisi", [
            'ke_status' => 'diverifikasi',
        ])->assertStatus(403);

        // Admin tidak boleh set dikerjakan
        $this->actingAs($admin)->postJson("/permintaan/{$tiketDisetujuiDev1->id}/transisi", [
            'ke_status' => 'dikerjakan',
        ])->assertStatus(403);

        // Developer 2 tidak boleh mengerjakan tugas Developer 1
        $this->actingAs($dev2)->postJson("/permintaan/{$tiketDisetujuiDev1->id}/transisi", [
            'ke_status' => 'dikerjakan',
        ])->assertStatus(403);
    }

    public function test_operator_lintas_instansi_mendapat_403_dan_developer_hanya_lihat_tugasnya(): void
    {
        $opDinas = User::where('username', 'operator.dinas')->firstOrFail();
        $opKec = User::where('username', 'operator.kecamatan')->firstOrFail();
        $dev1 = User::where('username', 'dev1')->firstOrFail();

        $tiketKec = Permintaan::where('perangkat_daerah_id', $opKec->perangkat_daerah_id)->firstOrFail();

        $this->actingAs($opDinas)->get("/permintaan/{$tiketKec->id}")->assertStatus(403);

        $responseDev = $this->actingAs($dev1)->get('/permintaan');
        $responseDev->assertOk();

        $visibleCount = Permintaan::visibleTo($dev1)->count();
        $this->assertGreaterThan(0, $visibleCount);
        $this->assertLessThan(Permintaan::count(), $visibleCount);
    }

    public function test_upload_tidak_valid_ditolak_422(): void
    {
        Storage::fake('local');
        $opDinas = User::where('username', 'operator.dinas')->firstOrFail();

        // File .exe ditolak
        $this->actingAs($opDinas)->post('/permintaan', [
            'judul' => 'Uji Upload Berbahaya',
            'jenis' => JenisPermintaan::AplikasiBaru->value,
            'deskripsi' => 'Deskripsi minimal dua puluh karakter untuk pengujian upload.',
            'target_selesai' => now()->addDays(5)->toDateString(),
            'lampiran' => [
                UploadedFile::fake()->create('malware.exe', 100, 'application/x-msdownload'),
            ],
        ])->assertSessionHasErrors('lampiran.0');

        // File PDF > 2 MB (2048 KB) ditolak
        $this->actingAs($opDinas)->post('/permintaan', [
            'judul' => 'Uji Upload Terlalu Besar',
            'jenis' => JenisPermintaan::AplikasiBaru->value,
            'deskripsi' => 'Deskripsi minimal dua puluh karakter untuk pengujian ukuran.',
            'target_selesai' => now()->addDays(5)->toDateString(),
            'lampiran' => [
                UploadedFile::fake()->create('besar.pdf', 3000, 'application/pdf'),
            ],
        ])->assertSessionHasErrors('lampiran.0');
    }

    public function test_riwayat_status_tidak_dapat_diubah_atau_dihapus(): void
    {
        $riwayat = RiwayatStatus::firstOrFail();

        $this->expectException(LogicException::class);
        $riwayat->delete();
    }

    public function test_cetak_surat_permohonan_terotorisasi_dan_notifikasi_login_logout(): void
    {
        $opDinas = User::where('username', 'operator.dinas')->firstOrFail();
        $opKec = User::where('username', 'operator.kecamatan')->firstOrFail();
        $tiketDinas = Permintaan::where('perangkat_daerah_id', $opDinas->perangkat_daerah_id)->firstOrFail();

        $this->post('/login', [
            'username' => 'operator.dinas',
            'password' => 'Operator#2026',
        ])->assertRedirect('/dashboard')->assertSessionHas('success');

        $this->actingAs($opDinas)->get("/permintaan/{$tiketDinas->id}/cetak")
            ->assertOk()
            ->assertSee($tiketDinas->kode_tiket);

        $this->actingAs($opKec)->get("/permintaan/{$tiketDinas->id}/cetak")
            ->assertStatus(403);

        $this->actingAs($opDinas)->post('/logout')
            ->assertRedirect('/login')
            ->assertSessionHas('success');
    }

    public function test_keamanan_xss_escaped_dan_security_headers_terpasang(): void
    {
        $opDinas = User::where('username', 'operator.dinas')->firstOrFail();

        $this->actingAs($opDinas)->post('/permintaan', [
            'judul' => '<script>alert(1)</script>',
            'jenis' => JenisPermintaan::AplikasiBaru->value,
            'deskripsi' => '<script>alert(1)</script> Deskripsi uji keamanan XSS pada input pengguna.',
            'target_selesai' => now()->addDays(5)->toDateString(),
        ])->assertRedirect();

        $tiket = Permintaan::where('judul', '<script>alert(1)</script>')->firstOrFail();

        $res = $this->actingAs($opDinas)->get("/permintaan/{$tiket->id}");
        $res->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }
}
