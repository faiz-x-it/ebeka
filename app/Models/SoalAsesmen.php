<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SoalAsesmen extends Model
{
    use HasFactory;

    protected $table = 'soal_asesmen';

    protected $fillable = [
        'asesmen_id',
        'nomor_soal',
        'soal_text',
        'pil_a',
        'skor_a',
        'kategori_a',
        'pil_b',
        'skor_b',
        'kategori_b',
        'pil_c',
        'skor_c',
        'kategori_c',
        'pil_d',
        'skor_d',
        'kategori_d',
        'pil_e',
        'skor_e',
        'kategori_e',
        'kategori_label',
    ];

    public function asesmen(): BelongsTo
    {
        return $this->belongsTo(Asesmen::class, 'asesmen_id');
    }

    public function getPilihan()
    {
        $pilihan = [];
        if ($this->pil_a) $pilihan['A'] = $this->pil_a;
        if ($this->pil_b) $pilihan['B'] = $this->pil_b;
        if ($this->pil_c) $pilihan['C'] = $this->pil_c;
        if ($this->pil_d) $pilihan['D'] = $this->pil_d;
        if ($this->pil_e) $pilihan['E'] = $this->pil_e;
        return $pilihan;
    }

    public function getSkor($jawaban)
    {
        $column = "skor_" . strtolower($jawaban);
        return $this->$column ?? 0;
    }

    public function getKategoriForJawaban($jawaban)
    {
        $column = "kategori_" . strtolower($jawaban);
        return $this->$column ?: $this->kategori_label ?: 'Lain-lain';
    }
}
