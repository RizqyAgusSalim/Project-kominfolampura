<?php

namespace App\Enums;

enum StatusPermintaan: string
{
    case Diajukan = 'diajukan';
    case Diverifikasi = 'diverifikasi';
    case Disetujui = 'disetujui';
    case Dikerjakan = 'dikerjakan';
    case Selesai = 'selesai';
    case Ditolak = 'ditolak';

    public function label(): string
    {
        return match ($this) {
            self::Diajukan => 'Diajukan',
            self::Diverifikasi => 'Diverifikasi',
            self::Disetujui => 'Disetujui',
            self::Dikerjakan => 'Dikerjakan',
            self::Selesai => 'Selesai',
            self::Ditolak => 'Ditolak',
        };
    }

    public function isFinal(): bool
    {
        return in_array($this, [self::Selesai, self::Ditolak], true);
    }

    /**
     * Warna latar dan teks sesuai DESIGN.md §4.2.
     */
    public function badgeStyle(): string
    {
        return match ($this) {
            self::Diajukan => 'background-color:#E5E7EB;color:#374151;',
            self::Diverifikasi => 'background-color:#DBEAFE;color:#1E40AF;',
            self::Disetujui => 'background-color:#E0E7FF;color:#3730A3;',
            self::Dikerjakan => 'background-color:#FEF3C7;color:#92400E;',
            self::Selesai => 'background-color:#D1FAE5;color:#065F46;',
            self::Ditolak => 'background-color:#FEE2E2;color:#991B1B;',
        };
    }
}
