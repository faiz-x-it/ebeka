<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('layanan_konseling', function (Blueprint $table) {
            $table->enum('jenis', ['pribadi', 'kelompok'])->default('pribadi')->after('warna');
            $table->boolean('allow_anonymous')->default(false)->after('jenis');
            $table->integer('max_anggota')->nullable()->after('allow_anonymous');
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->boolean('is_anonymous')->default(false)->after('layanan_id');
            $table->string('invite_code')->nullable()->after('is_anonymous');
        });

        Schema::create('ticket_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained('tickets')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_members');
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn(['is_anonymous', 'invite_code']);
        });
        Schema::table('layanan_konseling', function (Blueprint $table) {
            $table->dropColumn(['jenis', 'allow_anonymous', 'max_anggota']);
        });
    }
};
