<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Permission;
use App\Models\PermissionRole;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): mixed
    {
        $user = $request->user();
        if (! $user) {
            return redirect()->route('ebk.login');
        }

        // 1. Ambil nama route saat ini (misal: ebk.users.index)
        $routeName = $request->route()->getName();
        
        // 2. Map route name ke slug permission
        // Hilangkan 'ebk.' prefix
        $slug = str_replace('ebk.', '', (string)$routeName);
        
        // Mapping manual untuk route yang tidak mengikuti konvensi xxx.index
        if ($slug === 'hak-akses' || $slug === 'hak-akses.store') $slug = 'hakakses.index';
        if ($slug === 'rekap') $slug = 'rekap.index';
        if (str_starts_with($slug, 'users.')) $slug = 'users.index';
        if (str_starts_with($slug, 'layanan.')) $slug = 'layanan.index';
        if (str_starts_with($slug, 'tickets.')) $slug = 'tickets.index';
        if (str_starts_with($slug, 'catatan.')) $slug = 'catatan.index';
        if (str_starts_with($slug, 'chat.')) $slug = 'chat.index';
        if (str_starts_with($slug, 'pengaturan.')) $slug = 'pengaturan.index';

        // 3. Cek apakah ada di database
        $permission = Permission::where('slug', $slug)->first();
        if ($permission) {
            $hasAccess = PermissionRole::where('permission_id', $permission->id)
                ->where('role', $user->role)
                ->exists();
            
            if ($hasAccess) {
                return $next($request);
            } else {
                abort(403, 'Akses Ditolak: Fitur "' . $permission->nama . '" telah dinonaktifkan untuk peran ' . $user->role . ' oleh administrator.');
            }
        }

        // 4. Fallback: Gunakan pengecekan role hardcoded (untuk route non-menu)
        if (! in_array($user->role, $roles)) {
            abort(403, 'Akses ditolak. Peran Anda (' . $user->role . ') tidak diizinkan mengakses halaman ini.');
        }

        return $next($request);
    }
}