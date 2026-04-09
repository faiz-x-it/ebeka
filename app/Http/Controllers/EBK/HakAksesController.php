<?php

namespace App\Http\Controllers\EBK;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Permission;
use App\Models\PermissionRole;

class HakAksesController extends Controller
{
    /**
     * Display a matrix of permissions vs roles.
     */
    public function index()
    {
        $permissions = Permission::with('roles')->get();
        $roles = ['superadmin', 'admin', 'guru', 'siswa'];

        // Map roles to each permission for easier grouping in Blade
        $permissions = $permissions->map(function ($p) use ($roles) {
            $roleMap = [];
            foreach ($roles as $role) {
                $roleMap[$role] = $p->roles->contains('role', $role);
            }
            $p->roleMap = $roleMap;
            return $p;
        });

        return view('ebk.hakakses.index', compact('permissions', 'roles'));
    }

    /**
     * Update permissions matrix.
     */
    public function store(Request $request)
    {
        // permissions[slug][role] = on/off
        $data = $request->input('permissions', []);
        $roles = ['superadmin', 'admin', 'guru', 'siswa'];

        foreach ($data as $slug => $rolePerms) {
            $permission = Permission::where('slug', $slug)->first();
            if (!$permission) continue;

            foreach ($roles as $role) {
                $hasAccess = isset($rolePerms[$role]);
                
                if ($hasAccess) {
                    PermissionRole::firstOrCreate([
                        'permission_id' => $permission->id,
                        'role' => $role
                    ]);
                } else {
                    PermissionRole::where('permission_id', $permission->id)
                        ->where('role', $role)
                        ->delete();
                }
            }
        }

        return redirect()->route('ebk.hak-akses')->with('success', 'Hak akses berhasil diperbarui.');
    }
}
