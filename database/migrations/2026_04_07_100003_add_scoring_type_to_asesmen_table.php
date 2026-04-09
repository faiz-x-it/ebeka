<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asesmen', function (Blueprint $table) {
            $table->enum('scoring_type', ['PERCENTAGE', 'CATEGORY'])->default('PERCENTAGE')->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('asesmen', function (Blueprint $table) {
            $table->dropColumn('scoring_type');
        });
    }
};
