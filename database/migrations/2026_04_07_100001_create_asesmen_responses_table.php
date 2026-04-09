<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asesmen_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asesmen_id')->constrained('asesmen')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('users')->cascadeOnDelete();
            $table->json('answers');
            $table->timestamps();
            $table->unique(['asesmen_id', 'siswa_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asesmen_responses');
    }
};
