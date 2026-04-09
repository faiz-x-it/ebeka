<?php

namespace Database\Seeders;

use App\Models\Asesmen;
use App\Models\SoalAsesmen;
use Illuminate\Database\Seeder;

class AsesmenSeeder extends Seeder
{
    public function run(): void
    {
        $asesmen = Asesmen::create([
            'title' => 'Klasifikasi Gaya Belajar VAK',
            'description' => 'Kuis VAK untuk menentukan apakah siswa cenderung Visual, Auditory, atau Kinesthetic.',
            'questions' => [],
            'is_active' => true,
            'scoring_type' => 'CATEGORY',
        ]);

        $soalData = [
            ['soal_text' => 'Saat saya membaca materi, saya lebih mudah mengingat jika saya melihat diagram atau gambar.', 'pil_a' => 'Sangat setuju', 'skor_a' => 2, 'kategori_a' => 'Visual', 'pil_b' => 'Kurang setuju', 'skor_b' => 0, 'kategori_b' => 'Auditory', 'pil_c' => 'Kadang', 'skor_c' => 1, 'kategori_c' => 'Kinesthetic', 'pil_d' => 'Tidak setuju', 'skor_d' => 0, 'kategori_d' => 'Auditory', 'pil_e' => null, 'skor_e' => 0, 'kategori_e' => null],
            ['soal_text' => 'Saya lebih mudah memahami pelajaran ketika guru menjelaskan secara lisan.', 'pil_a' => 'Sangat setuju', 'skor_a' => 2, 'kategori_a' => 'Auditory', 'pil_b' => 'Kurang setuju', 'skor_b' => 0, 'kategori_b' => 'Visual', 'pil_c' => 'Kadang', 'skor_c' => 1, 'kategori_c' => 'Kinesthetic', 'pil_d' => 'Tidak setuju', 'skor_d' => 0, 'kategori_d' => 'Visual', 'pil_e' => null, 'skor_e' => 0, 'kategori_e' => null],
            ['soal_text' => 'Saya suka melakukan percobaan langsung daripada hanya membaca teori.', 'pil_a' => 'Sangat setuju', 'skor_a' => 2, 'kategori_a' => 'Kinesthetic', 'pil_b' => 'Kurang setuju', 'skor_b' => 0, 'kategori_b' => 'Visual', 'pil_c' => 'Kadang', 'skor_c' => 1, 'kategori_c' => 'Auditory', 'pil_d' => 'Tidak setuju', 'skor_d' => 0, 'kategori_d' => 'Visual', 'pil_e' => null, 'skor_e' => 0, 'kategori_e' => null],
            ['soal_text' => 'Saya mudah mengingat instruksi jika mendengarkannya langsung.', 'pil_a' => 'Sangat setuju', 'skor_a' => 2, 'kategori_a' => 'Auditory', 'pil_b' => 'Kurang setuju', 'skor_b' => 0, 'kategori_b' => 'Kinesthetic', 'pil_c' => 'Kadang', 'skor_c' => 1, 'kategori_c' => 'Visual', 'pil_d' => 'Tidak setuju', 'skor_d' => 0, 'kategori_d' => 'Visual', 'pil_e' => null, 'skor_e' => 0, 'kategori_e' => null],
            ['soal_text' => 'Saya belajar lebih baik ketika saya menulis catatan dan membuat sketsa.', 'pil_a' => 'Sangat setuju', 'skor_a' => 2, 'kategori_a' => 'Kinesthetic', 'pil_b' => 'Kurang setuju', 'skor_b' => 0, 'kategori_b' => 'Auditory', 'pil_c' => 'Kadang', 'skor_c' => 1, 'kategori_c' => 'Visual', 'pil_d' => 'Tidak setuju', 'skor_d' => 0, 'kategori_d' => 'Auditory', 'pil_e' => null, 'skor_e' => 0, 'kategori_e' => null],
            ['soal_text' => 'Saya cepat paham jika melihat slide, peta, atau bagan.', 'pil_a' => 'Sangat setuju', 'skor_a' => 2, 'kategori_a' => 'Visual', 'pil_b' => 'Kurang setuju', 'skor_b' => 0, 'kategori_b' => 'Kinesthetic', 'pil_c' => 'Kadang', 'skor_c' => 1, 'kategori_c' => 'Auditory', 'pil_d' => 'Tidak setuju', 'skor_d' => 0, 'kategori_d' => 'Auditory', 'pil_e' => null, 'skor_e' => 0, 'kategori_e' => null],
            ['soal_text' => 'Saya sering membayangkan kejadian atau konsep di dalam kepala saya.', 'pil_a' => 'Sangat setuju', 'skor_a' => 2, 'kategori_a' => 'Visual', 'pil_b' => 'Kurang setuju', 'skor_b' => 0, 'kategori_b' => 'Kinesthetic', 'pil_c' => 'Kadang', 'skor_c' => 1, 'kategori_c' => 'Auditory', 'pil_d' => 'Tidak setuju', 'skor_d' => 0, 'kategori_d' => 'Auditory', 'pil_e' => null, 'skor_e' => 0, 'kategori_e' => null],
            ['soal_text' => 'Saya belajar lebih efektif ketika mengikuti instruksi secara langsung.', 'pil_a' => 'Sangat setuju', 'skor_a' => 2, 'kategori_a' => 'Kinesthetic', 'pil_b' => 'Kurang setuju', 'skor_b' => 0, 'kategori_b' => 'Visual', 'pil_c' => 'Kadang', 'skor_c' => 1, 'kategori_c' => 'Auditory', 'pil_d' => 'Tidak setuju', 'skor_d' => 0, 'kategori_d' => 'Visual', 'pil_e' => null, 'skor_e' => 0, 'kategori_e' => null],
            ['soal_text' => 'Saya mudah mengingat cerita jika saya mendengarkannya berulang kali.', 'pil_a' => 'Sangat setuju', 'skor_a' => 2, 'kategori_a' => 'Auditory', 'pil_b' => 'Kurang setuju', 'skor_b' => 0, 'kategori_b' => 'Visual', 'pil_c' => 'Kadang', 'skor_c' => 1, 'kategori_c' => 'Kinesthetic', 'pil_d' => 'Tidak setuju', 'skor_d' => 0, 'kategori_d' => 'Visual', 'pil_e' => null, 'skor_e' => 0, 'kategori_e' => null],
            ['soal_text' => 'Saya sering menggunakan gestur atau gerakan tubuh untuk menjelaskan sesuatu.', 'pil_a' => 'Sangat setuju', 'skor_a' => 2, 'kategori_a' => 'Kinesthetic', 'pil_b' => 'Kurang setuju', 'skor_b' => 0, 'kategori_b' => 'Auditory', 'pil_c' => 'Kadang', 'skor_c' => 1, 'kategori_c' => 'Visual', 'pil_d' => 'Tidak setuju', 'skor_d' => 0, 'kategori_d' => 'Auditory', 'pil_e' => null, 'skor_e' => 0, 'kategori_e' => null],
        ];

        foreach ($soalData as $index => $item) {
            SoalAsesmen::create(array_merge($item, [
                'asesmen_id' => $asesmen->id,
                'nomor_soal' => $index + 1,
            ]));
        }
    }
}
