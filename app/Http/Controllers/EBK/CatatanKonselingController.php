<?php

namespace App\Http\Controllers\EBK;

use App\Http\Controllers\Controller;
use App\Models\CatatanKonseling;
use App\Models\User;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CatatanKonselingController extends Controller
{
    public function index(Request $request)
    {
        $guru = Auth::user();

        $query = CatatanKonseling::with(['siswa.dataKelas', 'ticket'])
            ->where('guru_id', $guru->id);

        if ($search = $request->search) {
            $query->whereHas('siswa', fn($q) => $q->where('name', 'like', "%$search%"));
        }
        if ($bulan = $request->bulan) {
            $query->whereMonth('tanggal', $bulan);
        }
        if ($kelas = $request->kelas) {
            $query->whereHas('siswa', fn($q) => $q->where('kelas', $kelas));
        }

        $catatans  = $query->latest('tanggal')->paginate(10)->withQueryString();
        $siswaList = User::where('role', 'siswa')->where('is_active', true)->with('dataKelas')->get();

        return view('ebk.catatan.index', compact('catatans', 'siswaList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'siswa_id'  => 'required|exists:users,id',
            'ticket_id' => 'nullable|exists:tickets,id',
            'tanggal'   => 'required|date',
            'judul'     => 'required|string|max:255',
            'masalah'   => 'required|string',
            'tindakan'  => 'required|string',
        ]);

        $data['guru_id'] = Auth::id();
        CatatanKonseling::create($data);

        return back()->with('success', 'Catatan konseling berhasil disimpan.');
    }

    public function update(Request $request, CatatanKonseling $catatan)
    {
        $data = $request->validate([
            'siswa_id' => 'required|exists:users,id',
            'tanggal'  => 'required|date',
            'judul'    => 'required|string|max:255',
            'masalah'  => 'required|string',
            'tindakan' => 'required|string',
        ]);

        $catatan->update($data);

        return back()->with('success', 'Catatan berhasil diperbarui.');
    }

    public function destroy(CatatanKonseling $catatan)
    {
        $catatan->delete();
        return back()->with('success', 'Catatan berhasil dihapus.');
    }
}
