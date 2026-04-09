<?php

namespace App\Http\Controllers\EBK;

use App\Http\Controllers\Controller;
use App\Models\Asesmen;
use App\Models\AsesmenResponse;
use App\Models\SoalAsesmen;
use App\Imports\SoalAsesmenImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class AsesmenController extends Controller
{
    public function index()
    {
        $asesmens = Asesmen::with('soalAsesmen')->latest()->paginate(12);
        return view('ebk.asesmen.index', compact('asesmens'));
    }

    public function create()
    {
        return view('ebk.asesmen.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assessment_type' => 'required|string|max:255',
            'scoring_type' => 'required|in:PERCENTAGE,CATEGORY',
            'questions' => 'required|array|min:1',
            'questions.*' => 'required|string|max:255',
            'is_active' => 'sometimes|boolean',
        ]);

        Asesmen::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'assessment_type' => $validated['assessment_type'],
            'scoring_type' => $validated['scoring_type'],
            'questions' => array_values($validated['questions']),
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('ebk.asesmen.index')->with('success', 'Asesmen berhasil ditambahkan.');
    }

    public function edit(Asesmen $asesmen)
    {
        $soalAsesmen = $asesmen->soalAsesmen()->get();
        return view('ebk.asesmen.edit', compact('asesmen', 'soalAsesmen'));
    }

    public function update(Request $request, Asesmen $asesmen)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assessment_type' => 'required|string|max:255',
            'scoring_type' => 'required|in:PERCENTAGE,CATEGORY',
            'questions' => 'required|array|min:1',
            'questions.*' => 'required|string|max:255',
            'is_active' => 'sometimes|boolean',
        ]);

        $asesmen->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'assessment_type' => $validated['assessment_type'],
            'scoring_type' => $validated['scoring_type'],
            'questions' => array_values($validated['questions']),
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('ebk.asesmen.index')->with('success', 'Asesmen berhasil diperbarui.');
    }

    public function destroy(Asesmen $asesmen)
    {
        $asesmen->soalAsesmen()->delete();
        $asesmen->delete();
        return back()->with('success', 'Asesmen berhasil dihapus.');
    }

    public function toggleActive(Asesmen $asesmen)
    {
        $asesmen->update(['is_active' => ! $asesmen->is_active]);
        return back()->with('success', 'Status asesmen berhasil diperbarui.');
    }

    public function toggleStatus(Asesmen $asesmen)
    {
        return $this->toggleActive($asesmen);
    }

    public function importExcel(Request $request, Asesmen $asesmen)
    {
        $request->validate(['file' => 'required|mimes:xlsx,xls,csv']);

        try {
            SoalAsesmen::where('asesmen_id', $asesmen->id)->delete();
            Excel::import(new SoalAsesmenImport($asesmen->id), $request->file('file'));
            return back()->with('success', 'Soal asesmen berhasil diimport dari Excel.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengimport file: ' . $e->getMessage());
        }
    }

    public function storeSoal(Request $request, Asesmen $asesmen)
    {
        $validated = $this->validateSoal($request);
        $validated['asesmen_id'] = $asesmen->id;
        SoalAsesmen::create($validated);

        return back()->with('success', 'Soal berhasil ditambahkan.');
    }

    public function updateSoal(Request $request, Asesmen $asesmen, SoalAsesmen $soal)
    {
        if ($soal->asesmen_id !== $asesmen->id) {
            abort(404);
        }

        $validated = $this->validateSoal($request);
        $soal->update($validated);

        return back()->with('success', 'Soal berhasil diperbarui.');
    }

    public function destroySoal(Asesmen $asesmen, SoalAsesmen $soal)
    {
        if ($soal->asesmen_id !== $asesmen->id) {
            abort(404);
        }

        $soal->delete();

        return back()->with('success', 'Soal berhasil dihapus.');
    }

    private function validateSoal(Request $request)
    {
        return $request->validate([
            'nomor_soal' => 'required|integer|min:1',
            'soal_text' => 'required|string|max:1000',
            'pil_a' => 'nullable|string|max:255',
            'skor_a' => 'nullable|numeric|min:0',
            'kategori_a' => 'nullable|string|max:255',
            'pil_b' => 'nullable|string|max:255',
            'skor_b' => 'nullable|numeric|min:0',
            'kategori_b' => 'nullable|string|max:255',
            'pil_c' => 'nullable|string|max:255',
            'skor_c' => 'nullable|numeric|min:0',
            'kategori_c' => 'nullable|string|max:255',
            'pil_d' => 'nullable|string|max:255',
            'skor_d' => 'nullable|numeric|min:0',
            'kategori_d' => 'nullable|string|max:255',
            'pil_e' => 'nullable|string|max:255',
            'skor_e' => 'nullable|numeric|min:0',
            'kategori_e' => 'nullable|string|max:255',
            'kategori_label' => 'nullable|string|max:255',
        ]);
    }

    public function showActive()
    {
        $user = Auth::user();
        $asesmens = Asesmen::where('is_active', true)->with('soalAsesmen')->latest()->get();
        $responses = AsesmenResponse::where('siswa_id', $user->id)->get()->keyBy('asesmen_id');

        return view('ebk.asesmen.select', compact('asesmens', 'responses'));
    }

    public function fill(Asesmen $asesmen)
    {
        if (! $asesmen->is_active) {
            return back()->with('error', 'Asesmen saat ini tidak aktif.');
        }

        $existing = AsesmenResponse::where('asesmen_id', $asesmen->id)
            ->where('siswa_id', Auth::id())
            ->first();

        return view('ebk.asesmen.fill', compact('asesmen', 'existing'));
    }

    public function submitResponse(Request $request, Asesmen $asesmen)
    {
        if (! $asesmen->is_active) {
            return back()->with('error', 'Asesmen saat ini tidak aktif.');
        }

        $validated = $request->validate([
            'jawaban' => 'array',
        ]);

        $soalAsesmen = $asesmen->soalAsesmen()->orderBy('nomor_soal')->get();
        
        if ($soalAsesmen->isEmpty()) {
            return back()->with('error', 'Asesmen belum memiliki soal. Silakan hubungi administrator.');
        }

        $jawaban = $validated['jawaban'] ?? [];
        $scoring = $this->calculateScore($asesmen, $soalAsesmen, $jawaban);

        $updateData = [
            'total_skor' => $scoring['total_skor'],
            'kategori_hasil' => $scoring['kategori_hasil'],
            'summary_data' => $scoring['summary_data'],
        ];

        if (Schema::hasColumn('asesmen_responses', 'jawaban')) {
            $updateData['jawaban'] = $jawaban;
        } elseif (Schema::hasColumn('asesmen_responses', 'answers')) {
            $updateData['answers'] = $jawaban;
        }

        AsesmenResponse::updateOrCreate(
            ['asesmen_id' => $asesmen->id, 'siswa_id' => Auth::id()],
            $updateData
        );

        return redirect()->route('ebk.asesmen.show-active')->with('success', 'Asesmen berhasil disimpan dan dinilai.');
    }

    private function calculateScore($asesmen, $soalAsesmen, $jawaban)
    {
        if ($asesmen->scoring_type === 'PERCENTAGE') {
            return $this->calculatePercentageScore($soalAsesmen, $jawaban);
        } else {
            return $this->calculateCategoryScore($soalAsesmen, $jawaban);
        }
    }

    private function calculatePercentageScore($soalAsesmen, $jawaban)
    {
        $totalSkor = 0;
        $maxSkor = 0;

        foreach ($soalAsesmen as $soal) {
            $maxScore = max($soal->skor_a, $soal->skor_b, $soal->skor_c, $soal->skor_d, $soal->skor_e);
            $maxSkor += $maxScore;

            if (isset($jawaban[$soal->id])) {
                $jawabSiswa = strtolower($jawaban[$soal->id]);
                if (in_array($jawabSiswa, ['a', 'b', 'c', 'd', 'e'])) {
                    $skor = $soal->{"skor_$jawabSiswa"} ?? 0;
                    $totalSkor += $skor;
                }
            }
        }

        $percentage = $maxSkor > 0 ? ($totalSkor / $maxSkor) * 100 : 0;
        
        if ($percentage > 80) {
            $kategori = 'Tinggi';
        } elseif ($percentage >= 50) {
            $kategori = 'Sedang';
        } else {
            $kategori = 'Rendah';
        }

        return [
            'total_skor' => round($percentage, 2),
            'kategori_hasil' => $kategori,
            'summary_data' => [
                'type' => 'PERCENTAGE',
                'skor_persentase' => round($percentage, 2),
                'skor_aktual' => $totalSkor,
                'skor_maksimal' => $maxSkor,
                'kategori' => $kategori,
            ],
        ];
    }

    private function calculateCategoryScore($soalAsesmen, $jawaban)
    {
        $categoryScores = [];

        foreach ($soalAsesmen as $soal) {
            if (!isset($jawaban[$soal->id])) {
                continue;
            }

            $jawabSiswa = strtolower($jawaban[$soal->id]);
            if (!in_array($jawabSiswa, ['a', 'b', 'c', 'd', 'e'])) {
                continue;
            }

            $kategori = $soal->getKategoriForJawaban($jawabSiswa);
            if (!isset($categoryScores[$kategori])) {
                $categoryScores[$kategori] = 0;
            }

            $skor = $soal->{"skor_$jawabSiswa"} ?? 0;
            $categoryScores[$kategori] += $skor;
        }

        $hasilKategori = array_key_first($categoryScores) ?? 'Lain-lain';
        $maxScore = 0;
        foreach ($categoryScores as $kategori => $skor) {
            if ($skor > $maxScore) {
                $maxScore = $skor;
                $hasilKategori = $kategori;
            }
        }

        $totalSkor = array_sum($categoryScores);

        return [
            'total_skor' => $totalSkor,
            'kategori_hasil' => $hasilKategori,
            'summary_data' => [
                'type' => 'CATEGORY',
                'category_breakdown' => $categoryScores,
                'highest_category' => $hasilKategori,
                'total_skor' => $totalSkor,
            ],
        ];
    }

    public function results(Request $request)
    {
        $query = AsesmenResponse::with(['asesmen', 'siswa'])->latest();

        if ($request->filled('asesmen_id')) {
            $query->where('asesmen_id', $request->input('asesmen_id'));
        }

        $responses = $query->paginate(12)->withQueryString();
        $asesmens = Asesmen::orderBy('title')->get();

        return view('ebk.asesmen.results', compact('responses', 'asesmens'));
    }

    public function show(AsesmenResponse $response)
    {
        $soalAsesmen = $response->asesmen->soalAsesmen()->orderBy('nomor_soal')->get();
        return view('ebk.asesmen.show', compact('response', 'soalAsesmen'));
    }
}
