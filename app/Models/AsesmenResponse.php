<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Asesmen;
use App\Models\User;

class AsesmenResponse extends Model
{
    use HasFactory;

    protected $fillable = [
        'asesmen_id',
        'siswa_id',
        'jawaban',
        'answers',
        'total_skor',
        'kategori_hasil',
        'summary_data',
    ];

    protected $casts = [
        'jawaban' => 'array',
        'answers' => 'array',
        'summary_data' => 'array',
    ];

    public function getJawabanAttribute($value)
    {
        if (!is_null($value)) {
            return $value;
        }

        if (array_key_exists('answers', $this->attributes)) {
            return json_decode($this->attributes['answers'], true) ?? [];
        }

        return [];
    }

    public function getAnswersAttribute($value)
    {
        if (!is_null($value)) {
            return $value;
        }

        if (array_key_exists('jawaban', $this->attributes)) {
            return json_decode($this->attributes['jawaban'], true) ?? [];
        }

        return [];
    }

    public function asesmen(): BelongsTo
    {
        return $this->belongsTo(Asesmen::class, 'asesmen_id');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }
}
