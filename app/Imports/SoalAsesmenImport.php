<?php

namespace App\Imports;

use App\Models\SoalAsesmen;
use App\Models\Asesmen;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class SoalAsesmenImport implements ToModel, WithHeadingRow, WithValidation
{
    private $asesmenId;

    public function __construct($asesmenId)
    {
        $this->asesmenId = $asesmenId;
    }

    public function model(array $row)
    {
        return new SoalAsesmen([
            'asesmen_id' => $this->asesmenId,
            'nomor_soal' => $row['no'] ?? 0,
            'soal_text' => $row['soal'] ?? '',
            'pil_a' => $row['pil_a'] ?? null,
            'skor_a' => $row['skor_a'] ?? 0,
            'kategori_a' => $row['kategori_a'] ?? null,
            'pil_b' => $row['pil_b'] ?? null,
            'skor_b' => $row['skor_b'] ?? 0,
            'kategori_b' => $row['kategori_b'] ?? null,
            'pil_c' => $row['pil_c'] ?? null,
            'skor_c' => $row['skor_c'] ?? 0,
            'kategori_c' => $row['kategori_c'] ?? null,
            'pil_d' => $row['pil_d'] ?? null,
            'skor_d' => $row['skor_d'] ?? 0,
            'kategori_d' => $row['kategori_d'] ?? null,
            'pil_e' => $row['pil_e'] ?? null,
            'skor_e' => $row['skor_e'] ?? 0,
            'kategori_e' => $row['kategori_e'] ?? null,
            'kategori_label' => $row['label_kategori'] ?? null,
        ]);
    }

    public function rules(): array
    {
        return [
            'soal' => 'required|string',
        ];
    }
}
