# Multi Role App

Aplikasi web berbasis Laravel 12 + Livewire 4 dengan sistem autentikasi multi-role.

## Stack Teknologi

- **Laravel 12** — PHP Framework
- **Livewire 4** — Full-stack reactive components
- **Spatie Laravel Permission** — Role-Based Access Control (RBAC)
- **Tailwind CSS** (via CDN) — Styling
- **MySQL** — Database

## Fitur

### Role yang Tersedia
| Role | Deskripsi |
|---|---|
| **Admin** | Akses penuh, kelola pengguna & role |
| **Dosen** | Akses akademik dosen (input nilai, lihat KRS) |
| **Mahasiswa** | Akses mahasiswa (KRS, lihat nilai) |
| **Operator** | Kelola pengguna & data akademik |

### Halaman / Komponen
- **Login** — Autentikasi dengan validasi & proteksi brute-force
- **Dashboard** — Tampilan berbeda per role (statistik kontekstual)
- **Manajemen Pengguna** — CRUD pengguna + filter/search + toggle status (Admin & Operator)
- **Manajemen Role** — Kelola role & assignment izin akses (Admin only)
- **Profil** — Update profil & ubah password

## Instalasi

```bash
# Clone/buka project
cd multi_role_project

# Install dependencies
composer install

# Copy environment
cp .env.example .env

# Generate app key
php artisan key:generate

# Konfigurasi database di .env
DB_DATABASE=multi_role_app
DB_USERNAME=root
DB_PASSWORD=

# Jalankan migrasi dan seeder
php artisan migrate:fresh --seed

# Jalankan server
php artisan serve
```

## Akun Demo

| Role | Email | Password |
|---|---|---|
| Admin | admin@example.com | password |
| Dosen | dosen@example.com | password |
| Mahasiswa | mahasiswa@example.com | password |
| Operator | operator@example.com | password |

## Struktur Project

```
app/
├── Http/Middleware/
│   ├── CheckRole.php          ← Middleware cek role
│   └── RedirectIfAuthenticated.php
├── Livewire/
│   ├── Auth/
│   │   └── Login.php          ← Halaman login
│   ├── Admin/
│   │   └── RoleManagement.php ← Kelola role & izin
│   ├── Dashboard/
│   │   └── Index.php          ← Dashboard per role
│   ├── UserManagement/
│   │   └── Index.php          ← CRUD pengguna
│   └── Profile.php            ← Profil pengguna
├── Models/
│   └── User.php               ← Model dengan HasRoles & SoftDeletes
database/
├── seeders/
│   ├── RolesAndPermissionsSeeder.php
│   └── UserSeeder.php
```


<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
