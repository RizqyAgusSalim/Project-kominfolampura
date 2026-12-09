<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PermintaanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode_tiket' => $this->kode_tiket,
            'judul' => $this->judul,
            'jenis' => $this->jenis?->value,
            'status' => $this->status?->value,
            'prioritas' => $this->prioritas?->value,
            'target_selesai' => $this->target_selesai?->format('Y-m-d'),
            'perangkat_daerah' => $this->perangkatDaerah ? [
                'id' => $this->perangkatDaerah->id,
                'nama' => $this->perangkatDaerah->nama,
            ] : null,
            'developer' => $this->developer ? [
                'id' => $this->developer->id,
                'name' => $this->developer->name,
            ] : null,
            'created_at' => $this->created_at?->timezone('Asia/Jakarta')->toIso8601String(),
        ];
    }
}
