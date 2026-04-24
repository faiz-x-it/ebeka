<?php

namespace App\Http\Controllers\EBK;

use App\Http\Controllers\Controller;
use App\Models\LayananKonseling;
use Illuminate\Http\Request;

class LayananKonselingController extends Controller
{
    public function index()
    {
        $layanans = LayananKonseling::withCount('tickets')->get();
        return view('ebk.layanan.index', compact('layanans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'            => 'required|string|max:255',
            'deskripsi'       => 'nullable|string',
            'icon'            => 'nullable|string|max:50',
            'warna'           => 'nullable|string|max:20',
            'jenis'           => 'required|in:pribadi,kelompok',
            'allow_anonymous' => 'boolean',
            'max_anggota'     => 'nullable|integer|min:2|max:50',
        ]);
        $data['is_active'] = true;
        $data['allow_anonymous'] = $request->boolean('allow_anonymous', false);
        
        LayananKonseling::create($data);
        return back()->with('success', 'Kategori layanan berhasil ditambahkan.');
    }

    public function update(Request $request, LayananKonseling $layanan)
    {
        $data = $request->validate([
            'nama'            => 'required|string|max:255',
            'deskripsi'       => 'nullable|string',
            'icon'            => 'nullable|string|max:50',
            'warna'           => 'nullable|string|max:20',
            'is_active'       => 'boolean',
            'jenis'           => 'required|in:pribadi,kelompok',
            'allow_anonymous' => 'boolean',
            'max_anggota'     => 'nullable|integer|min:2|max:50',
        ]);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['allow_anonymous'] = $request->boolean('allow_anonymous', false);
        
        $layanan->update($data);
        return back()->with('success', 'Kategori layanan berhasil diperbarui.');
    }

    public function destroy(LayananKonseling $layanan)
    {
        $layanan->delete();
        return back()->with('success', 'Kategori layanan berhasil dihapus.');
    }
}
