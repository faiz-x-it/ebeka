<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asesmen', function (Blueprint $table) {
            if (!Schema::hasColumn('asesmen', 'assessment_type')) {
                $table->string('assessment_type')->nullable()->after('description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('asesmen', function (Blueprint $table) {
            if (Schema::hasColumn('asesmen', 'assessment_type')) {
                $table->dropColumn('assessment_type');
            }
        });
    }
};
