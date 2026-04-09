<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('soal_asesmen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asesmen_id')->constrained('asesmen')->cascadeOnDelete();
            $table->integer('nomor_soal')->default(1);
            $table->text('soal_text');
            
            // Pilihan A
            $table->string('pil_a')->nullable();
            $table->integer('skor_a')->default(0);
            
            // Pilihan B
            $table->string('pil_b')->nullable();
            $table->integer('skor_b')->default(0);
            
            // Pilihan C
            $table->string('pil_c')->nullable();
            $table->integer('skor_c')->default(0);
            
            // Pilihan D
            $table->string('pil_d')->nullable();
            $table->integer('skor_d')->default(0);
            
            // Pilihan E
            $table->string('pil_e')->nullable();
            $table->integer('skor_e')->default(0);
            
            // Kategori untuk mode CATEGORY
            $table->string('kategori_label')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('soal_asesmen');
    }
};
