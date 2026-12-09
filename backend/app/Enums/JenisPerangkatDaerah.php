<?php

namespace App\Enums;

enum JenisPerangkatDaerah: string
{
    case Dinas = 'dinas';
    case Kecamatan = 'kecamatan';
    case Badan = 'badan';
    case Lainnya = 'lainnya';

    public function label(): string
    {
        return match ($this) {
            self::Dinas => 'Dinas',
            self::Kecamatan => 'Kecamatan',
            self::Badan => 'Badan',
            self::Lainnya => 'Lainnya',
        };
    }
}
