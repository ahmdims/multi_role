<?php

namespace App\Livewire\Dashboard;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Index extends Component
{
    public string $roleName = '';
    public array $stats = [];

    public function mount(): void
    {
        $user = Auth::user();
        $this->roleName = $user->getRoleNames()->first() ?? 'guest';
        $this->stats = $this->loadStats();
    }

    private function loadStats(): array
    {
        $user = Auth::user();

        return match ($this->roleName) {
            'admin' => [
                ['label' => 'Total Pengguna', 'value' => \App\Models\User::count(), 'icon' => 'users', 'color' => 'blue'],
                ['label' => 'Total Dosen', 'value' => \App\Models\User::role('dosen')->count(), 'icon' => 'academic-cap', 'color' => 'green'],
                ['label' => 'Total Mahasiswa', 'value' => \App\Models\User::role('mahasiswa')->count(), 'icon' => 'user-group', 'color' => 'purple'],
                ['label' => 'Total Operator', 'value' => \App\Models\User::role('operator')->count(), 'icon' => 'briefcase', 'color' => 'yellow'],
            ],
            'dosen' => [
                ['label' => 'Mata Kuliah Aktif', 'value' => 4, 'icon' => 'book-open', 'color' => 'blue'],
                ['label' => 'Total Mahasiswa', 'value' => 120, 'icon' => 'user-group', 'color' => 'green'],
                ['label' => 'Nilai Belum Input', 'value' => 15, 'icon' => 'clipboard-list', 'color' => 'red'],
                ['label' => 'Semester Aktif', 'value' => 'Ganjil 2025/2026', 'icon' => 'calendar', 'color' => 'purple'],
            ],
            'mahasiswa' => [
                ['label' => 'SKS Diambil', 'value' => 20, 'icon' => 'academic-cap', 'color' => 'blue'],
                ['label' => 'IPK', 'value' => '3.75', 'icon' => 'chart-bar', 'color' => 'green'],
                ['label' => 'Semester', 'value' => 5, 'icon' => 'calendar', 'color' => 'purple'],
                ['label' => 'Mata Kuliah', 'value' => 6, 'icon' => 'book-open', 'color' => 'yellow'],
            ],
            'operator' => [
                ['label' => 'Total Pengguna', 'value' => \App\Models\User::count(), 'icon' => 'users', 'color' => 'blue'],
                ['label' => 'Pengguna Aktif', 'value' => \App\Models\User::where('is_active', true)->count(), 'icon' => 'check-circle', 'color' => 'green'],
                ['label' => 'Semester Aktif', 'value' => 'Ganjil 2025/2026', 'icon' => 'calendar', 'color' => 'purple'],
                ['label' => 'Total Mahasiswa', 'value' => \App\Models\User::role('mahasiswa')->count(), 'icon' => 'user-group', 'color' => 'yellow'],
            ],
            default => [],
        };
    }

    public function render()
    {
        return view('livewire.dashboard.index', [
            'roleName' => $this->roleName,
            'stats' => $this->stats,
        ])->layout('layouts.app');
    }
}
