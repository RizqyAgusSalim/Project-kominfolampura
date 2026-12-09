<?php

namespace App\Enums;

enum JenisPermintaan: string
{
    case AplikasiBaru = 'aplikasi_baru';
    case PengembanganFitur = 'pengembangan_fitur';
    case PerbaikanBug = 'perbaikan_bug';
    case IntegrasiData = 'integrasi_data';
    case Lainnya = 'lainnya';

    public function label(): string
    {
        return match ($this) {
            self::AplikasiBaru => 'Aplikasi Baru',
            self::PengembanganFitur => 'Pengembangan Fitur',
            self::PerbaikanBug => 'Perbaikan Bug',
            self::IntegrasiData => 'Integrasi Data',
            self::Lainnya => 'Lainnya',
        };
    }
}
