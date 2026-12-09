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
}
