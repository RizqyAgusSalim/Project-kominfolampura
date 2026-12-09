<?php

namespace Database\Seeders;

use App\Enums\JenisPerangkatDaerah;
use App\Models\PerangkatDaerah;
use Illuminate\Database\Seeder;

class PerangkatDaerahSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'kode' => 'DISKOMINFO',
                'nama' => 'Dinas Komunikasi dan Informatika',
                'jenis' => JenisPerangkatDaerah::Dinas,
            ],
            [
                'kode' => 'DISDIK',
                'nama' => 'Dinas Pendidikan',
                'jenis' => JenisPerangkatDaerah::Dinas,
            ],
            [
                'kode' => 'DINKES',
                'nama' => 'Dinas Kesehatan',
                'jenis' => JenisPerangkatDaerah::Dinas,
            ],
            [
                'kode' => 'KEC-KTB',
                'nama' => 'Kecamatan Kotabumi',
                'jenis' => JenisPerangkatDaerah::Kecamatan,
            ],
            [
                'kode' => 'KEC-ABG',
                'nama' => 'Kecamatan Abung Selatan',
                'jenis' => JenisPerangkatDaerah::Kecamatan,
            ],
        ];

        foreach ($items as $item) {
            PerangkatDaerah::updateOrCreate(
                ['kode' => $item['kode']],
                ['nama' => $item['nama'], 'jenis' => $item['jenis']]
            );
        }
    }
}
