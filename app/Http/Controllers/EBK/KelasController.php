<?php

namespace App\Http\Controllers\EBK;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $query = Kelas::with('guru');

        if ($search = $request->search) {
            $query->where('name', 'like', "%$search%");
        }

        $kelasList = $query->orderBy('name')->paginate(20)->withQueryString();
        $guruList = User::where('role', 'guru')->where('is_active', true)->orderBy('name')->get();

        return view('ebk.kelas.index', compact('kelasList', 'guruList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255|unique:kelas,name',
            'guru_id' => 'required|exists:users,id',
        ]);

        Kelas::create($data);

        return back()->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function update(Request $request, Kelas $kelas)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255|unique:kelas,name,' . $kelas->id,
            'guru_id' => 'required|exists:users,id',
        ]);

        $kelas->update($data);

        return back()->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kelas)
    {
        // Check if there are students in this class
        if ($kelas->students()->count() > 0) {
            return back()->with('error', 'Kelas tidak dapat dihapus karena masih memiliki siswa.');
        }

        $kelas->delete();
        return back()->with('success', 'Kelas berhasil dihapus.');
    }
}
