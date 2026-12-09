<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\PerangkatDaerah;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $diskominfo = PerangkatDaerah::where('kode', 'DISKOMINFO')->firstOrFail();
        $disdik = PerangkatDaerah::where('kode', 'DISDIK')->firstOrFail();
        $kotabumi = PerangkatDaerah::where('kode', 'KEC-KTB')->firstOrFail();

        $users = [
            [
                'name' => 'Administrator Diskominfo',
                'username' => 'admin',
                'email' => 'admin@lampungutara.test',
                'password' => 'Admin#2026',
                'role' => Role::Admin,
                'perangkat_daerah_id' => $diskominfo->id,
                'is_active' => true,
            ],
            [
                'name' => 'Raka Pratama (Developer 1)',
                'username' => 'dev1',
                'email' => 'dev1@lampungutara.test',
                'password' => 'Dev#2026',
                'role' => Role::Developer,
                'perangkat_daerah_id' => $diskominfo->id,
                'is_active' => true,
            ],
            [
                'name' => 'Siti Rahma (Developer 2)',
                'username' => 'dev2',
                'email' => 'dev2@lampungutara.test',
                'password' => 'Dev#2026',
                'role' => Role::Developer,
                'perangkat_daerah_id' => $diskominfo->id,
                'is_active' => true,
            ],
            [
                'name' => 'Budi Santoso (Operator Dinas)',
                'username' => 'operator.dinas',
                'email' => 'operator.dinas@lampungutara.test',
                'password' => 'Operator#2026',
                'role' => Role::Operator,
                'perangkat_daerah_id' => $disdik->id,
                'is_active' => true,
            ],
            [
                'name' => 'Dewi Lestari (Operator Kecamatan)',
                'username' => 'operator.kecamatan',
                'email' => 'operator.kecamatan@lampungutara.test',
                'password' => 'Operator#2026',
                'role' => Role::Operator,
                'perangkat_daerah_id' => $kotabumi->id,
                'is_active' => true,
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['username' => $data['username']],
                $data
            );
        }
    }
}
