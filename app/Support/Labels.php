<?php

namespace App\Support;

class Labels
{
    public static function status(?string $status): string
    {
        return match ($status) {
            'draft' => 'Draf',
            'active' => 'Aktif',
            'archived' => 'Arsip',
            'published' => 'Terbit',
            default => $status ? ucfirst($status) : '-',
        };
    }

    public static function role(?string $role): string
    {
        return match ($role) {
            'admin' => 'Admin',
            'dosen' => 'Dosen',
            'mahasiswa' => 'Mahasiswa',
            default => $role ? ucfirst($role) : '-',
        };
    }

    public static function materialType(?string $type): string
    {
        return match ($type) {
            'link' => 'Tautan',
            'file' => 'Berkas',
            default => $type ? ucfirst($type) : '-',
        };
    }

    public static function percent(float|int $value, int $decimals = 1): string
    {
        return number_format($value, $decimals, ',', '.').'%';
    }

    public static function megabytes(int $bytes): string
    {
        return number_format($bytes / 1048576, 2, ',', '.').' MB';
    }
}
