<?php

namespace App\Http\Controllers\EBK;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($search = $request->search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('nis_nip', 'like', "%$search%");
            });
        }

        if ($role = $request->role) {
            $query->where('role', $role);
        }

        if ($kelas_id = $request->kelas_id) {
            $query->where('kelas_id', $kelas_id);
        }

        $users = $query->with('dataKelas')->orderBy('role')->orderBy('name')->paginate(20)->withQueryString();
        $kelasList = Kelas::orderBy('name')->get();

        return view('ebk.users.index', compact('users', 'kelasList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|string|min:8',
            'role'     => ['required', Rule::in(['superadmin', 'admin', 'guru', 'siswa'])],
            'nis_nip'  => 'nullable|string|max:50',
            'kelas_id' => [
                $request->role === 'siswa' ? 'required' : 'nullable',
                'exists:kelas,id'
            ],
            'no_hp'    => 'nullable|string|max:20',
        ]);

        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = true;

        User::create($data);

        return back()->with('success', 'User berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role'    => ['required', Rule::in(['superadmin', 'admin', 'guru', 'siswa'])],
            'nis_nip' => 'nullable|string|max:50',
            'kelas_id'=> [
                $request->role === 'siswa' ? 'required' : 'nullable',
                'exists:kelas,id'
            ],
            'no_hp'   => 'nullable|string|max:20',
        ]);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success', 'User berhasil dihapus.');
    }

    public function toggleActive(User $user)
    {
        $user->update(['is_active' => ! $user->is_active]);
        return back()->with('success', 'Status user diperbarui.');
    }
}
