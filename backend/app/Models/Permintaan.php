<?php

namespace App\Models;

use App\Enums\JenisPermintaan;
use App\Enums\Prioritas;
use App\Enums\StatusPermintaan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Permintaan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'permintaan';

    protected $fillable = [
        'kode_tiket',
        'pemohon_id',
        'perangkat_daerah_id',
        'developer_id',
        'judul',
        'jenis',
        'deskripsi',
        'target_selesai',
        'prioritas',
        'status',
        'alasan_penolakan',
    ];

    protected function casts(): array
    {
        return [
            'jenis' => JenisPermintaan::class,
            'prioritas' => Prioritas::class,
            'status' => StatusPermintaan::class,
            'target_selesai' => 'date',
        ];
    }

    /**
     * Scope query sesuai cakupan data masing-masing peran (PRD §3).
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isAdmin()) {
            return $query;
        }

        if ($user->isDeveloper()) {
            return $query->where('developer_id', $user->id);
        }

        return $query->where('perangkat_daerah_id', $user->perangkat_daerah_id);
    }

    public function pemohon(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pemohon_id');
    }

    public function perangkatDaerah(): BelongsTo
    {
        return $this->belongsTo(PerangkatDaerah::class);
    }

    public function developer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'developer_id');
    }

    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(RiwayatStatus::class)->orderBy('created_at')->orderBy('id');
    }

    public function lampiran(): HasMany
    {
        return $this->hasMany(Lampiran::class);
    }
}
