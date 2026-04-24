<?php

namespace App\Http\Controllers\EBK;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class ProfilController extends Controller
{
    public function index()
    {
        return view('ebk.profil.index', ['user' => Auth::user()->load('dataKelas')]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'no_hp'          => 'nullable|string|max:20',
            'spesialisasi'   => 'nullable|string|max:255',
            'jam_konsultasi' => 'nullable|string|max:100',
            'pendidikan'     => 'nullable|string|max:100',
        ]);

        $user->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.current_password' => 'Password lama tidak sesuai.',
            'password.confirmed'              => 'Konfirmasi password baru tidak cocok.',
            'password.min'                    => 'Password baru minimal 8 karakter.',
        ]);

        $user = Auth::user();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        // Re-login to maintain session
        Auth::login($user);

        return back()->with('success', 'Password berhasil diubah.');
    }
}
