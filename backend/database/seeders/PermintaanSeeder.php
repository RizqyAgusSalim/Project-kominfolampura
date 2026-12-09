<?php

namespace Database\Seeders;

use App\Enums\JenisPermintaan;
use App\Enums\Prioritas;
use App\Enums\StatusPermintaan;
use App\Models\Permintaan;
use App\Models\RiwayatStatus;
use App\Models\User;
use App\Services\StatusTransitionService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermintaanSeeder extends Seeder
{
    public function run(): void
    {
        if (Permintaan::withTrashed()->count() > 0) {
            return;
        }

        $admin = User::where('username', 'admin')->firstOrFail();
        $dev1 = User::where('username', 'dev1')->firstOrFail();
        $dev2 = User::where('username', 'dev2')->firstOrFail();
        $opDinas = User::where('username', 'operator.dinas')->firstOrFail();
        $opKec = User::where('username', 'operator.kecamatan')->firstOrFail();

        $transitionService = app(StatusTransitionService::class);
        $tahun = now()->format('Y');

        $daftarTiket = [
            // 3 diajukan
            ['judul' => 'Portal Informasi Beasiswa Daerah', 'jenis' => JenisPermintaan::AplikasiBaru, 'pemohon' => $opDinas, 'target' => StatusPermintaan::Diajukan, 'dev' => null, 'prio' => null],
            ['judul' => 'Formulir Pengaduan Layanan Kecamatan', 'jenis' => JenisPermintaan::AplikasiBaru, 'pemohon' => $opKec, 'target' => StatusPermintaan::Diajukan, 'dev' => null, 'prio' => null],
            ['judul' => 'Perbaikan Ekspor Rekap Absensi Guru', 'jenis' => JenisPermintaan::PerbaikanBug, 'pemohon' => $opDinas, 'target' => StatusPermintaan::Diajukan, 'dev' => null, 'prio' => null],

            // 2 diverifikasi
            ['judul' => 'Integrasi Data Dapodik Wilayah', 'jenis' => JenisPermintaan::IntegrasiData, 'pemohon' => $opDinas, 'target' => StatusPermintaan::Diverifikasi, 'dev' => null, 'prio' => null],
            ['judul' => 'Sistem Antrean Surat Keterangan Domisili', 'jenis' => JenisPermintaan::AplikasiBaru, 'pemohon' => $opKec, 'target' => StatusPermintaan::Diverifikasi, 'dev' => null, 'prio' => null],

            // 2 disetujui
            ['judul' => 'Penambahan Modul Inventaris Aset Sekolah', 'jenis' => JenisPermintaan::PengembanganFitur, 'pemohon' => $opDinas, 'target' => StatusPermintaan::Disetujui, 'dev' => $dev1, 'prio' => Prioritas::Tinggi],
            ['judul' => 'Dashboard Monitoring Posyandu Kecamatan', 'jenis' => JenisPermintaan::AplikasiBaru, 'pemohon' => $opKec, 'target' => StatusPermintaan::Disetujui, 'dev' => $dev2, 'prio' => Prioritas::Sedang],

            // 3 dikerjakan
            ['judul' => 'Aplikasi E-Arsip Surat Masuk Kecamatan', 'jenis' => JenisPermintaan::AplikasiBaru, 'pemohon' => $opKec, 'target' => StatusPermintaan::Dikerjakan, 'dev' => $dev1, 'prio' => Prioritas::Mendesak],
            ['judul' => 'Sinkronisasi Data Siswa Penerima BOS', 'jenis' => JenisPermintaan::IntegrasiData, 'pemohon' => $opDinas, 'target' => StatusPermintaan::Dikerjakan, 'dev' => $dev2, 'prio' => Prioritas::Tinggi],
            ['judul' => 'Perbaikan Cetak Kartu Ujian Sekolah', 'jenis' => JenisPermintaan::PerbaikanBug, 'pemohon' => $opDinas, 'target' => StatusPermintaan::Dikerjakan, 'dev' => $dev1, 'prio' => Prioritas::Sedang],

            // 3 selesai
            ['judul' => 'Website Profil Resmi Kecamatan Kotabumi', 'jenis' => JenisPermintaan::AplikasiBaru, 'pemohon' => $opKec, 'target' => StatusPermintaan::Selesai, 'dev' => $dev2, 'prio' => Prioritas::Sedang],
            ['judul' => 'Fitur Notifikasi Jadwal Rapat Kepala Dinas', 'jenis' => JenisPermintaan::PengembanganFitur, 'pemohon' => $opDinas, 'target' => StatusPermintaan::Selesai, 'dev' => $dev1, 'prio' => Prioritas::Rendah],
            ['judul' => 'Perbaikan Login Portal Pengumuman PPDB', 'jenis' => JenisPermintaan::PerbaikanBug, 'pemohon' => $opDinas, 'target' => StatusPermintaan::Selesai, 'dev' => $dev2, 'prio' => Prioritas::Mendesak],

            // 2 ditolak
            ['judul' => 'Pembuatan Aplikasi Game Edukasi Offline', 'jenis' => JenisPermintaan::Lainnya, 'pemohon' => $opDinas, 'target' => StatusPermintaan::Ditolak, 'dev' => null, 'prio' => null],
            ['judul' => 'Pengadaan Website Pribadi Unit Kerja', 'jenis' => JenisPermintaan::AplikasiBaru, 'pemohon' => $opKec, 'target' => StatusPermintaan::Ditolak, 'dev' => null, 'prio' => null],
        ];

        foreach ($daftarTiket as $index => $item) {
            $nomor = str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT);
            $kodeTiket = "REQ-{$tahun}-{$nomor}";

            $permintaan = DB::transaction(function () use ($item, $kodeTiket) {
                $p = Permintaan::create([
                    'kode_tiket' => $kodeTiket,
                    'pemohon_id' => $item['pemohon']->id,
                    'perangkat_daerah_id' => $item['pemohon']->perangkat_daerah_id,
                    'judul' => $item['judul'],
                    'jenis' => $item['jenis'],
                    'deskripsi' => "Permintaan pengembangan untuk {$item['judul']} guna mendukung pelayanan publik perangkat daerah secara terintegrasi.",
                    'target_selesai' => now()->addDays(14 + $item['pemohon']->id + 5)->toDateString(),
                    'status' => StatusPermintaan::Diajukan,
                ]);

                RiwayatStatus::create([
                    'permintaan_id' => $p->id,
                    'dari_status' => null,
                    'ke_status' => StatusPermintaan::Diajukan,
                    'diubah_oleh' => $item['pemohon']->id,
                    'catatan' => 'Permintaan diajukan oleh operator perangkat daerah.',
                    'created_at' => now()->subDays(10),
                ]);

                return $p;
            });

            $target = $item['target'];

            if ($target === StatusPermintaan::Ditolak) {
                $transitionService->transition($permintaan, StatusPermintaan::Ditolak, $admin, [
                    'alasan' => 'Ruang lingkup di luar prioritas layanan aplikasi pemerintahan daerah tahun anggaran berjalan.',
                ]);
                continue;
            }

            if (in_array($target, [
                StatusPermintaan::Diverifikasi,
                StatusPermintaan::Disetujui,
                StatusPermintaan::Dikerjakan,
                StatusPermintaan::Selesai,
            ], true)) {
                $permintaan = $transitionService->transition($permintaan, StatusPermintaan::Diverifikasi, $admin, [
                    'catatan' => 'Dokumen kebutuhan telah diverifikasi.',
                ]);
            }

            if (in_array($target, [
                StatusPermintaan::Disetujui,
                StatusPermintaan::Dikerjakan,
                StatusPermintaan::Selesai,
            ], true)) {
                $permintaan = $transitionService->transition($permintaan, StatusPermintaan::Disetujui, $admin, [
                    'developer_id' => $item['dev']->id,
                    'prioritas' => $item['prio']->value,
                    'catatan' => 'Disetujui dan ditugaskan ke developer.',
                ]);
            }

            if (in_array($target, [
                StatusPermintaan::Dikerjakan,
                StatusPermintaan::Selesai,
            ], true)) {
                $permintaan = $transitionService->transition($permintaan, StatusPermintaan::Dikerjakan, $item['dev'], [
                    'catatan' => 'Analisis kebutuhan dan pengembangan modul sedang berjalan.',
                ]);
            }

            if ($target === StatusPermintaan::Selesai) {
                $transitionService->transition($permintaan, StatusPermintaan::Selesai, $item['dev'], [
                    'catatan' => 'Pengembangan selesai, telah diuji coba dan siap digunakan.',
                ]);
            }
        }
    }
}
