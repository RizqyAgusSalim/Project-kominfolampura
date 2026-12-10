<?php

namespace Tests\Feature;

use App\Models\Permintaan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SipadApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_api_login_me_dan_logout_mencabut_token(): void
    {
        $resLogin = $this->postJson('/api/login', [
            'username' => 'operator.dinas',
            'password' => 'Operator#2026',
        ]);

        $resLogin->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.token_type', 'Bearer')
            ->assertJsonPath('data.user.username', 'operator.dinas');

        $token = $resLogin->json('data.token');

        $this->withToken($token)->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('data.username', 'operator.dinas');

        $this->withToken($token)->postJson('/api/logout')
            ->assertOk()
            ->assertJsonPath('success', true);

        // Reset auth guard cache in test process before re-checking revoked token
        $this->app['auth']->forgetGuards();

        $this->withToken($token)->getJson('/api/me')
            ->assertStatus(401)
            ->assertJsonPath('success', false);
    }

    public function test_api_login_gagal_401_dan_tanpa_token_401_json(): void
    {
        $this->postJson('/api/login', [
            'username' => 'operator.dinas',
            'password' => 'SalahBanget',
        ])->assertStatus(401)->assertJsonPath('success', false);

        // Tanpa Accept header sekalipun harus dijawab JSON 401
        $this->get('/api/permintaan')
            ->assertStatus(401)
            ->assertJsonPath('success', false)
            ->assertJsonPath('data', null);
    }

    public function test_api_permintaan_scope_peran_validasi_422_idor_403_dan_404(): void
    {
        $opDinas = User::where('username', 'operator.dinas')->firstOrFail();
        $opKec = User::where('username', 'operator.kecamatan')->firstOrFail();
        $dev1 = User::where('username', 'dev1')->firstOrFail();

        $tokenOpDinas = $opDinas->createToken('test')->plainTextToken;
        $tokenDev1 = $dev1->createToken('test')->plainTextToken;

        // Daftar permintaan Operator Dinas hanya milik instansinya
        $resList = $this->withToken($tokenOpDinas)->getJson('/api/permintaan?per_page=10');
        $resList->assertOk()
            ->assertJsonPath('meta.per_page', 10);
        $this->assertSame(
            Permintaan::where('perangkat_daerah_id', $opDinas->perangkat_daerah_id)->count(),
            $resList->json('meta.total')
        );

        // Filter status tidak valid -> 422
        $this->withToken($tokenOpDinas)->getJson('/api/permintaan?status=tidak_ada')
            ->assertStatus(422)
            ->assertJsonStructure(['success', 'message', 'data', 'errors' => ['status']]);

        // Detail tiket milik sendiri -> 200 dengan riwayat
        $tiketDinas = Permintaan::where('perangkat_daerah_id', $opDinas->perangkat_daerah_id)->firstOrFail();
        $this->withToken($tokenOpDinas)->getJson("/api/permintaan/{$tiketDinas->id}")
            ->assertOk()
            ->assertJsonStructure(['success', 'message', 'data' => ['id', 'kode_tiket', 'riwayat', 'lampiran']]);

        // Operator Dinas akses tiket Kecamatan -> 403
        $tiketKec = Permintaan::where('perangkat_daerah_id', $opKec->perangkat_daerah_id)->firstOrFail();
        $this->withToken($tokenOpDinas)->getJson("/api/permintaan/{$tiketKec->id}")
            ->assertStatus(403)
            ->assertJsonPath('success', false);

        // Developer 1 hanya melihat tugasnya
        $this->app['auth']->forgetGuards();
        $resDev = $this->withToken($tokenDev1)->getJson('/api/permintaan');
        $resDev->assertOk();
        $this->assertSame(
            Permintaan::where('developer_id', $dev1->id)->count(),
            $resDev->json('meta.total')
        );

        // Tiket tidak ada -> 404
        $this->withToken($tokenOpDinas)->getJson('/api/permintaan/99999')
            ->assertStatus(404)
            ->assertJsonPath('success', false);
    }

    public function test_api_transisi_status_dan_developers_berhasil_serta_proteksi_403_422(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $dev1 = User::where('username', 'dev1')->firstOrFail();
        $opDinas = User::where('username', 'operator.dinas')->firstOrFail();

        $tokenAdmin = $admin->createToken('test')->plainTextToken;
        $tokenDev1 = $dev1->createToken('test')->plainTextToken;
        $tokenOp = $opDinas->createToken('test')->plainTextToken;

        $tiket = Permintaan::where('status', 'diajukan')->firstOrFail();

        // Operator tidak boleh lihat /api/developers atau ubah status
        $this->withToken($tokenOp)->getJson('/api/developers')->assertStatus(403);
        $this->withToken($tokenOp)->postJson("/api/permintaan/{$tiket->id}/transisi", [
            'ke_status' => 'diverifikasi',
        ])->assertStatus(403);

        // Admin ambil daftar developer & verifikasi
        $this->app['auth']->forgetGuards();
        $this->withToken($tokenAdmin)->getJson('/api/developers')->assertOk();
        $this->withToken($tokenAdmin)->postJson("/api/permintaan/{$tiket->id}/transisi", [
            'ke_status' => 'diverifikasi',
        ])->assertOk()->assertJsonPath('data.status', 'diverifikasi');

        // Admin setujui -> disetujui
        $this->withToken($tokenAdmin)->postJson("/api/permintaan/{$tiket->id}/transisi", [
            'ke_status' => 'disetujui',
            'developer_id' => $dev1->id,
            'prioritas' => 'tinggi',
        ])->assertOk()->assertJsonPath('data.status', 'disetujui');

        // Developer mulai kerjakan
        $this->app['auth']->forgetGuards();
        $this->withToken($tokenDev1)->postJson("/api/permintaan/{$tiket->id}/transisi", [
            'ke_status' => 'dikerjakan',
        ])->assertOk()->assertJsonPath('data.status', 'dikerjakan');
    }

    public function test_api_operator_dapat_mengajukan_permintaan_dan_non_operator_ditolak_403(): void
    {
        $opDinas = User::where('username', 'operator.dinas')->firstOrFail();
        $admin = User::where('username', 'admin')->firstOrFail();

        $tokenOp = $opDinas->createToken('test')->plainTextToken;
        $tokenAdmin = $admin->createToken('test')->plainTextToken;

        // Admin tidak boleh mengajukan permintaan -> 403
        $this->withToken($tokenAdmin)->postJson('/api/permintaan', [
            'judul' => 'Percobaan Admin Ajukan',
            'jenis' => 'aplikasi_baru',
            'deskripsi' => 'Deskripsi minimal dua puluh karakter untuk pengujian API.',
            'target_selesai' => now()->addDays(7)->toDateString(),
        ])->assertStatus(403);

        // Operator mengajukan permintaan -> 201
        $this->app['auth']->forgetGuards();
        $this->withToken($tokenOp)->postJson('/api/permintaan', [
            'judul' => 'Aplikasi Mobile Pengaduan Dinas',
            'jenis' => 'aplikasi_baru',
            'deskripsi' => 'Aplikasi mobile untuk menerima pengaduan layanan masyarakat secara cepat.',
            'target_selesai' => now()->addDays(10)->toDateString(),
        ])->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', 'diajukan');
    }
}
