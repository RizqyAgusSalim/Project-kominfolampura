<?php

namespace App\Enums;

enum Prioritas: string
{
    case Rendah = 'rendah';
    case Sedang = 'sedang';
    case Tinggi = 'tinggi';
    case Mendesak = 'mendesak';

    public function label(): string
    {
        return match ($this) {
            self::Rendah => 'Rendah',
            self::Sedang => 'Sedang',
            self::Tinggi => 'Tinggi',
            self::Mendesak => 'Mendesak',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Rendah => '#6B7280',
            self::Sedang => '#2563EB',
            self::Tinggi => '#EA580C',
            self::Mendesak => '#DC2626',
        };
    }
}
