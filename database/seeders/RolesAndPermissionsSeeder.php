<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // User management
            'user.view',
            'user.create',
            'user.edit',
            'user.delete',
            // Role management
            'role.view',
            'role.create',
            'role.edit',
            'role.delete',
            // Dashboard
            'dashboard.admin',
            'dashboard.dosen',
            'dashboard.mahasiswa',
            'dashboard.operator',
            // Academic
            'matakuliah.view',
            'matakuliah.create',
            'matakuliah.edit',
            'matakuliah.delete',
            'nilai.view',
            'nilai.input',
            'nilai.edit',
            'krs.view',
            'krs.create',
            'krs.delete',
            // Report
            'laporan.view',
            'laporan.export',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles and assign permissions
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions(Permission::all());

        $dosen = Role::firstOrCreate(['name' => 'dosen']);
        $dosen->syncPermissions([
            'dashboard.dosen',
            'matakuliah.view',
            'nilai.view',
            'nilai.input',
            'nilai.edit',
            'krs.view',
            'laporan.view',
            'laporan.export',
        ]);

        $mahasiswa = Role::firstOrCreate(['name' => 'mahasiswa']);
        $mahasiswa->syncPermissions([
            'dashboard.mahasiswa',
            'matakuliah.view',
            'nilai.view',
            'krs.view',
            'krs.create',
            'krs.delete',
        ]);

        $operator = Role::firstOrCreate(['name' => 'operator']);
        $operator->syncPermissions([
            'dashboard.operator',
            'user.view',
            'user.create',
            'user.edit',
            'matakuliah.view',
            'matakuliah.create',
            'matakuliah.edit',
            'nilai.view',
            'krs.view',
            'laporan.view',
            'laporan.export',
        ]);
    }
}
