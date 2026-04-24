<?php

namespace App\Http\Controllers\EBK;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\User;
use App\Models\Kelas;
use App\Models\CatatanKonseling;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RekapController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $guruId = $user->isGuru() ? $user->id : null;

        $rekapSiswa = User::where('role', 'siswa')
            ->with(['dataKelas'])
            ->withCount([
                'ticketsSebagaiSiswa as total_kasus' => function ($q) use ($guruId) {
                    if ($guruId) $q->where('guru_id', $guruId);
                },
                'ticketsSebagaiSiswa as selesai' => function ($q) use ($guruId) {
                    $q->where('status', 'selesai');
                    if ($guruId) $q->where('guru_id', $guruId);
                },
            ])
            ->get()
            ->filter(fn($u) => $u->total_kasus > 0);

        // Rekap per kelas (menggunakan model Kelas)
        $rekapKelas = Kelas::withCount('students')
            ->get()
            ->map(function ($kelas) use ($guruId) {
                $siswaIds = $kelas->students()->where('role', 'siswa')->pluck('id');
                $kelas->total_siswa = $siswaIds->count();
                $kelas->pernah_konsultasi = Ticket::whereIn('siswa_id', $siswaIds)->distinct('siswa_id')->count('siswa_id');
                $kelas->total_kasus = Ticket::whereIn('siswa_id', $siswaIds)->count();
                $kelas->persen = $kelas->total_siswa > 0 ? round($kelas->pernah_konsultasi / $kelas->total_siswa * 100) : 0;
                return $kelas;
            });

        // Rekap per bulan
        $rekapBulan = Ticket::selectRaw("strftime('%m', created_at) as bulan, strftime('%Y', created_at) as tahun, COUNT(*) as total_masuk, SUM(CASE WHEN status='selesai' THEN 1 ELSE 0 END) as diselesaikan")
            ->when($guruId, fn($q) => $q->where('guru_id', $guruId))
            ->groupByRaw("strftime('%Y-%m', created_at)")
            ->orderByRaw("strftime('%Y-%m', created_at) DESC")
            ->limit(12)
            ->get();

        return view('ebk.rekap.index', compact('rekapSiswa', 'rekapKelas', 'rekapBulan'));
    }
}
