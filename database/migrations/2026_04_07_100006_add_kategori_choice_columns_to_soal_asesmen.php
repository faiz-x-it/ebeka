<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('soal_asesmen', function (Blueprint $table) {
            if (!Schema::hasColumn('soal_asesmen', 'kategori_a')) {
                $table->string('kategori_a')->nullable()->after('skor_a');
            }
            if (!Schema::hasColumn('soal_asesmen', 'kategori_b')) {
                $table->string('kategori_b')->nullable()->after('skor_b');
            }
            if (!Schema::hasColumn('soal_asesmen', 'kategori_c')) {
                $table->string('kategori_c')->nullable()->after('skor_c');
            }
            if (!Schema::hasColumn('soal_asesmen', 'kategori_d')) {
                $table->string('kategori_d')->nullable()->after('skor_d');
            }
            if (!Schema::hasColumn('soal_asesmen', 'kategori_e')) {
                $table->string('kategori_e')->nullable()->after('skor_e');
            }
        });
    }

    public function down(): void
    {
        Schema::table('soal_asesmen', function (Blueprint $table) {
            $table->dropColumn(['kategori_a', 'kategori_b', 'kategori_c', 'kategori_d', 'kategori_e']);
        });
    }
};
