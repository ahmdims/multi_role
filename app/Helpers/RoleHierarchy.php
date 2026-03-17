<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Role;

/**
 * RoleHierarchy
 *
 * Hierarki role sepenuhnya diambil dari kolom `level` pada tabel `roles`.
 * Semakin tinggi nilai `level`, semakin tinggi otoritas role tersebut.
 *
 * Keuntungan pendekatan DB-driven:
 *  - Super Admin dapat mengubah level langsung dari UI tanpa deploy ulang.
 *  - Penambahan role baru cukup set nilai `level` yang sesuai.
 *  - Tidak ada magic number tersebar di kode.
 *
 * Cache di-invalidate otomatis setiap kali ada perubahan level (lihat clearCache()).
 */
class RoleHierarchy
{
    private const CACHE_KEY = 'role_hierarchy_levels';
    private const CACHE_TTL = 300; // detik (5 menit)

    // -------------------------------------------------------------------------
    // Cache helpers
    // -------------------------------------------------------------------------

    /**
     * Ambil semua role beserta levelnya dari cache / DB.
     * Format: ['admin' => 100, 'operator' => 75, ...]
     *
     * @return array<string, int>
     */
    public static function all(): array
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return Role::pluck('level', 'name')->toArray();
        });
    }

    /**
     * Hapus cache hierarki. Dipanggil setelah level diubah melalui UI.
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    // -------------------------------------------------------------------------
    // Query helpers
    // -------------------------------------------------------------------------

    /**
     * Ambil level numerik sebuah role.
     * Role tidak dikenal → 0.
     */
    public static function getLevel(string $roleName): int
    {
        return self::all()[$roleName] ?? 0;
    }

    /**
     * Periksa apakah $managerRole boleh mengelola $targetRole.
     * Syarat: level manager LEBIH TINGGI dari level target.
     */
    public static function canManage(string $managerRole, string $targetRole): bool
    {
        return self::getLevel($managerRole) > self::getLevel($targetRole);
    }

    /**
     * Ambil nama-nama role yang levelnya LEBIH RENDAH dari $managerRole.
     *
     * @return array<string>
     */
    public static function getLowerRoles(string $managerRole): array
    {
        $myLevel = self::getLevel($managerRole);
        if ($myLevel === 0) {
            return [];
        }

        return array_keys(
            array_filter(self::all(), fn(int $level) => $level < $myLevel)
        );
    }

    /**
     * Semua role diurutkan dari level tertinggi ke terendah.
     *
     * @return array<string, int>
     */
    public static function getAllSorted(): array
    {
        $levels = self::all();
        arsort($levels);
        return $levels;
    }

    /**
     * Label singkat human-readable untuk level numerik (dipakai di UI).
     * Tidak ada hardcode per role — hanya bracket angka.
     */
    public static function getLevelLabel(string $roleName): string
    {
        $level = self::getLevel($roleName);
        $name = ucfirst($roleName);

        return $level > 0
            ? "Level {$level} — {$name}"
            : "Level 0 — Tidak Terdefinisi";
    }
}

