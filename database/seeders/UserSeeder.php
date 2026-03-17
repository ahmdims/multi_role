<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Single-role users
        $users = [
            [
                'name' => 'Administrator',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'roles' => ['admin'],
            ],
            [
                'name' => 'Siti Operator',
                'email' => 'operator@example.com',
                'password' => Hash::make('password'),
                'roles' => ['operator'],
            ],
            [
                'name' => 'Dr. Budi Santoso',
                'email' => 'dosen@example.com',
                'password' => Hash::make('password'),
                'roles' => ['dosen'],
            ],
            [
                'name' => 'Andi Mahasiswa',
                'email' => 'mahasiswa@example.com',
                'password' => Hash::make('password'),
                'roles' => ['mahasiswa'],
            ],
            // Multi-role user: dosen yang juga terdaftar sebagai mahasiswa (S3)
            [
                'name' => 'Dr. Candra Multirole',
                'email' => 'multirole@example.com',
                'password' => Hash::make('password'),
                'roles' => ['dosen', 'mahasiswa'],
            ],
        ];

        foreach ($users as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => $data['password'],
                    'is_active' => true,
                ]
            );
            // syncRoles agar tidak duplikat saat re-seed
            $user->syncRoles($data['roles']);
        }
    }
}
