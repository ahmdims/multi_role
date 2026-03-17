<?php

namespace App\Helpers;

/**
 * Role Hierarchy
 *
 * Terinspirasi dari struktur institusional siakad-id (Modules/Gate/Models/Role.php):
 *   - Level 5: Admin Perguruan Tinggi (admin_perguruan_tinggi)  → setara ROLE_ADMINPT
 *   - Level 4: Pimpinan / Operator tingkat PT                   → setara ROLE_REKTOR / admin operasional
 *   - Level 3: Pimpinan Fakultas / Unit Head                    → setara ROLE_DEKAN, ROLE_KAPRODI
 *   - Level 2: Tenaga Pengajar                                  → setara ROLE_DOSEN
 *   - Level 1: Mahasiswa                                        → pengguna akhir
 *
 * Aturan: pengguna hanya boleh melakukan CRUD terhadap pengguna dengan level
 * LEBIH RENDAH dari level-nya sendiri (tidak boleh pada level sama/lebih tinggi).
 */
class RoleHierarchy
{
    /**
     * Level hierarki role — semakin tinggi angka, semakin tinggi otoritas.
     * Dapat diperluas dengan role baru tanpa mengubah logika inti.
     */
    const LEVELS = [
        'admin' => 5,   // Admin Perguruan Tinggi — akses penuh
        'operator' => 4,   // Operator / Staff Admin PT
        'dosen' => 3,   // Tenaga Pengajar / Kaprodi
        'mahasiswa' => 1,   // Mahasiswa / Pengguna akhir
    ];

    /**
     * Ambil level numerik sebuah role.
     * Role tidak dikenal → level 0 (tidak bisa dikelola oleh siapapun kecuali admin).
     */
    public static function getLevel(string $role): int
    {
        return self::LEVELS[$role] ?? 0;
    }

    /**
     * Ambil semua nama role yang levelnya LEBIH RENDAH dari $managerRole.
     *
     * @return array<string> nama-nama role yang bisa dikelola
     */
    public static function getLowerRoles(string $managerRole): array
    {
        $myLevel = self::getLevel($managerRole);
        if ($myLevel === 0) {
            return [];
        }

        return array_keys(
            array_filter(self::LEVELS, fn(int $level) => $level < $myLevel)
        );
    }

    /**
     * Periksa apakah $managerRole boleh mengelola $targetRole.
     * Manager hanya boleh mengelola role dengan level LEBIH RENDAH.
     */
    public static function canManage(string $managerRole, string $targetRole): bool
    {
        return self::getLevel($managerRole) > self::getLevel($targetRole);
    }

    /**
     * Mendapatkan label hierarki yang human-readable untuk ditampilkan di UI.
     */
    public static function getLevelLabel(string $role): string
    {
        $level = self::getLevel($role);
        return match (true) {
            $level >= 5 => 'Level 5 — Admin Perguruan Tinggi',
            $level >= 4 => 'Level 4 — Operator / Staff',
            $level >= 3 => 'Level 3 — Tenaga Pengajar',
            $level >= 1 => 'Level 1 — Mahasiswa',
            default => 'Level 0 — Tidak Terdefinisi',
        };
    }

    /**
     * Mendapatkan semua role beserta level-nya (sorted dari tertinggi ke terendah).
     *
     * @return array<string, int>
     */
    public static function getAllSorted(): array
    {
        $levels = self::LEVELS;
        arsort($levels);
        return $levels;
    }
}
