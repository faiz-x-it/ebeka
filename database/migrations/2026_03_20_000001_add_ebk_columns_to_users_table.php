<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['superadmin', 'admin', 'guru', 'siswa'])->default('siswa')->after('email');
            $table->string('nis_nip')->nullable()->after('role');
            $table->string('kelas')->nullable()->after('nis_nip');
            $table->string('no_hp')->nullable()->after('kelas');
            $table->boolean('is_active')->default(true)->after('no_hp');
            $table->string('spesialisasi')->nullable()->after('is_active');
            $table->string('jam_konsultasi')->nullable()->after('spesialisasi');
            $table->string('pendidikan')->nullable()->after('jam_konsultasi');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'nis_nip', 'kelas', 'no_hp', 'is_active', 'spesialisasi', 'jam_konsultasi', 'pendidikan']);
        });
    }
};
