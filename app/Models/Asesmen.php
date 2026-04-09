<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Asesmen extends Model
{
    use HasFactory;

    protected $table = 'asesmen';

    protected $fillable = [
        'title',
        'description',
        'assessment_type',
        'questions',
        'is_active',
        'scoring_type',
    ];

    protected $casts = [
        'questions' => 'array',
        'is_active' => 'boolean',
    ];

    public function responses(): HasMany
    {
        return $this->hasMany(AsesmenResponse::class, 'asesmen_id');
    }

    public function soalAsesmen(): HasMany
    {
        return $this->hasMany(SoalAsesmen::class, 'asesmen_id')->orderBy('nomor_soal');
    }

    public function getMaxSkor()
    {
        return $this->soalAsesmen()->get()->sum(function ($soal) {
            return max($soal->skor_a, $soal->skor_b, $soal->skor_c, $soal->skor_d, $soal->skor_e);
        });
    }
}
