<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'username' => $this->username,
            'role' => $this->role?->value,
            'perangkat_daerah' => $this->perangkatDaerah ? [
                'id' => $this->perangkatDaerah->id,
                'nama' => $this->perangkatDaerah->nama,
            ] : null,
        ];
    }
}
