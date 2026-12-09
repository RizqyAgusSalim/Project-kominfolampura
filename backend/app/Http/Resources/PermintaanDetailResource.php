<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PermintaanDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode_tiket' => $this->kode_tiket,
            'judul' => $this->judul,
            'jenis' => $this->jenis?->value,
            'deskripsi' => $this->deskripsi,
            'status' => $this->status?->value,
            'prioritas' => $this->prioritas?->value,
            'target_selesai' => $this->target_selesai?->format('Y-m-d'),
            'alasan_penolakan' => $this->alasan_penolakan,
            'perangkat_daerah' => $this->perangkatDaerah ? [
                'id' => $this->perangkatDaerah->id,
                'nama' => $this->perangkatDaerah->nama,
            ] : null,
            'pemohon' => $this->pemohon ? [
                'id' => $this->pemohon->id,
                'name' => $this->pemohon->name,
                'username' => $this->pemohon->username,
            ] : null,
            'developer' => $this->developer ? [
                'id' => $this->developer->id,
                'name' => $this->developer->name,
                'username' => $this->developer->username,
            ] : null,
            'lampiran' => $this->lampiran->map(fn ($file) => [
                'id' => $file->id,
                'nama' => $file->nama_asli,
                'ukuran' => $file->ukuran,
                'mime' => $file->mime,
            ])->values(),
            'riwayat' => $this->riwayatStatus->map(fn ($r) => [
                'dari_status' => $r->dari_status?->value,
                'ke_status' => $r->ke_status?->value,
                'catatan' => $r->catatan,
                'diubah_oleh' => $r->pengubah?->name ?? '-',
                'created_at' => $r->created_at?->timezone('Asia/Jakarta')->toIso8601String(),
            ])->values(),
            'created_at' => $this->created_at?->timezone('Asia/Jakarta')->toIso8601String(),
            'updated_at' => $this->updated_at?->timezone('Asia/Jakarta')->toIso8601String(),
        ];
    }
}
