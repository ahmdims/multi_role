<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            // Semakin tinggi angka, semakin tinggi otoritas.
            // Level 0 = tidak terdefinisi / role eksternal.
            $table->unsignedTinyInteger('level')->default(0)->after('guard_name')
                ->comment('Hierarki role: angka lebih tinggi = otoritas lebih tinggi');
        });

        // Set level default untuk role bawaan
        DB::table('roles')->where('name', 'admin')->update(['level' => 100]);
        DB::table('roles')->where('name', 'operator')->update(['level' => 75]);
        DB::table('roles')->where('name', 'dosen')->update(['level' => 50]);
        DB::table('roles')->where('name', 'mahasiswa')->update(['level' => 10]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->dropColumn('level');
        });
    }
};
