<?php

namespace App\Models;

use App\Enums\StatusPermintaan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

class RiwayatStatus extends Model
{
    protected $table = 'riwayat_status';

    public $timestamps = false;

    protected $fillable = [
        'permintaan_id',
        'dari_status',
        'ke_status',
        'diubah_oleh',
        'catatan',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'dari_status' => StatusPermintaan::class,
            'ke_status' => StatusPermintaan::class,
            'created_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // Riwayat status bersifat append-only (PRD §4.1 & AGENT.md §5).
        static::updating(function (): never {
            throw new LogicException('Riwayat status bersifat append-only dan tidak dapat diubah.');
        });

        static::deleting(function (): never {
            throw new LogicException('Riwayat status bersifat append-only dan tidak dapat dihapus.');
        });
    }

    public function permintaan(): BelongsTo
    {
        return $this->belongsTo(Permintaan::class);
    }

    public function pengubah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diubah_oleh');
    }
}
