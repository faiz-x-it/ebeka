<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asesmen_responses', function (Blueprint $table) {
            $table->integer('total_skor')->default(0)->after('answers');
            $table->string('kategori_hasil')->nullable()->after('total_skor');
            $table->json('summary_data')->nullable()->after('kategori_hasil');
        });
    }

    public function down(): void
    {
        Schema::table('asesmen_responses', function (Blueprint $table) {
            $table->dropColumn(['total_skor', 'kategori_hasil', 'summary_data']);
        });
    }
};
