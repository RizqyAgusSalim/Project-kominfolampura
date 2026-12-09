<?php

namespace App\Services;

use App\Enums\StatusPermintaan;
use App\Models\Permintaan;
use App\Models\RiwayatStatus;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PermintaanService
{
    public function __construct(
        private readonly LampiranService $lampiranService,
    ) {}

    public function generateKodeTiket(): string
    {
        $tahun = now()->format('Y');
        $prefix = "REQ-{$tahun}-";
        $urut = Permintaan::withTrashed()
            ->where('kode_tiket', 'like', $prefix.'%')
            ->count() + 1;

        while (Permintaan::withTrashed()->where('kode_tiket', $prefix.str_pad((string) $urut, 4, '0', STR_PAD_LEFT))->exists()) {
            $urut++;
        }

        return $prefix.str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }

    public function create(User $pemohon, array $data, array $files = []): Permintaan
    {
        return DB::transaction(function () use ($pemohon, $data, $files) {
            $permintaan = Permintaan::create([
                'kode_tiket' => $this->generateKodeTiket(),
                'pemohon_id' => $pemohon->id,
                'perangkat_daerah_id' => $pemohon->perangkat_daerah_id,
                'judul' => $data['judul'],
                'jenis' => $data['jenis'],
                'deskripsi' => $data['deskripsi'],
                'target_selesai' => $data['target_selesai'],
                'status' => StatusPermintaan::Diajukan,
            ]);

            RiwayatStatus::create([
                'permintaan_id' => $permintaan->id,
                'dari_status' => null,
                'ke_status' => StatusPermintaan::Diajukan,
                'diubah_oleh' => $pemohon->id,
                'catatan' => 'Permintaan diajukan oleh operator perangkat daerah.',
                'created_at' => now(),
            ]);

            if ($files !== []) {
                $this->lampiranService->storeMany($permintaan, $pemohon, $files);
            }

            return $permintaan;
        });
    }

    public function update(Permintaan $permintaan, User $aktor, array $data, array $files = []): Permintaan
    {
        return DB::transaction(function () use ($permintaan, $aktor, $data, $files) {
            $permintaan->update([
                'judul' => $data['judul'],
                'jenis' => $data['jenis'],
                'deskripsi' => $data['deskripsi'],
                'target_selesai' => $data['target_selesai'],
            ]);

            if ($files !== []) {
                $this->lampiranService->storeMany($permintaan, $aktor, $files);
            }

            return $permintaan->fresh(['lampiran']);
        });
    }
}
