<?php

namespace App\Http\Controllers\EBK;

use App\Http\Controllers\Controller;
use App\Models\PengaturanLembaga;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function index()
    {
        $settings = PengaturanLembaga::pluck('value', 'key');
        return view('ebk.pengaturan.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $fields = [
            'nama_sekolah', 'npsn', 'alamat', 'no_telepon',
            'email_sekolah', 'kepala_sekolah', 'tahun_ajaran',
            'semester', 'mode_rahasia', 'notifikasi_email', 'chat_realtime',
        ];

        foreach ($fields as $key) {
            PengaturanLembaga::set($key, $request->input($key, ''));
        }

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
