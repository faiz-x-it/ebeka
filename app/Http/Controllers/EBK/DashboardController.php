<?php

namespace App\Http\Controllers\EBK;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\User;
use App\Models\CatatanKonseling;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $role = $user->role;

        $stats = match ($role) {
            'superadmin' => [
                ['icon' => 'fas fa-users',             'val' => User::count(),                                  'label' => 'Total User',        'cls' => ''],
                ['icon' => 'fas fa-ticket-alt',         'val' => Ticket::count(),                               'label' => 'Total Tiket',       'cls' => 'gold'],
                ['icon' => 'fas fa-chalkboard-teacher', 'val' => User::where('role', 'guru')->count(),           'label' => 'Guru BK',           'cls' => 'slate'],
                ['icon' => 'fas fa-check-circle',       'val' => Ticket::where('status', 'selesai')->count() . ' / ' . Ticket::count(), 'label' => 'Tiket Selesai', 'cls' => 'danger'],
            ],
            'admin' => [
                ['icon' => 'fas fa-user-graduate', 'val' => User::where('role', 'siswa')->count(),              'label' => 'Total Siswa',  'cls' => ''],
                ['icon' => 'fas fa-ticket-alt',    'val' => Ticket::count(),                                    'label' => 'Total Tiket',  'cls' => 'gold'],
                ['icon' => 'fas fa-clock',         'val' => Ticket::where('status', 'menunggu')->count(),        'label' => 'Menunggu',     'cls' => 'danger'],
                ['icon' => 'fas fa-check-circle',  'val' => Ticket::where('status', 'selesai')->count(),         'label' => 'Selesai',      'cls' => 'slate'],
            ],
            'guru' => [
                ['icon' => 'fas fa-ticket-alt',   'val' => Ticket::where('guru_id', $user->id)->whereIn('status', ['menunggu', 'diproses'])->count(), 'label' => 'Tiket Aktif',        'cls' => ''],
                ['icon' => 'fas fa-clock',         'val' => Ticket::where('guru_id', $user->id)->where('status', 'menunggu')->count(),                 'label' => 'Menunggu Balasan',   'cls' => 'gold'],
                ['icon' => 'fas fa-users',         'val' => Ticket::where('guru_id', $user->id)->distinct('siswa_id')->count('siswa_id'),              'label' => 'Siswa Dibimbing',    'cls' => 'slate'],
                ['icon' => 'fas fa-check-circle',  'val' => Ticket::where('guru_id', $user->id)->where('status', 'selesai')->count(),                  'label' => 'Total Selesai',      'cls' => ''],
            ],
            'siswa' => [
                ['icon' => 'fas fa-ticket-alt',   'val' => Ticket::where('siswa_id', $user->id)->count(),                                         'label' => 'Tiket Saya',     'cls' => ''],
                ['icon' => 'fas fa-comments',      'val' => Ticket::where('siswa_id', $user->id)->where('status', 'diproses')->count(),             'label' => 'Chat Aktif',     'cls' => 'gold'],
                ['icon' => 'fas fa-check-circle',  'val' => Ticket::where('siswa_id', $user->id)->where('status', 'selesai')->count(),              'label' => 'Selesai',        'cls' => 'slate'],
                ['icon' => 'fas fa-shield-alt',    'val' => '100%',                                                                                 'label' => 'Privasi Terjaga','cls' => ''],
            ],
            default => [],
        };

        $recentTickets = Ticket::with(['siswa', 'layanan'])
            ->when($role === 'guru', fn($q) => $q->where('guru_id', $user->id))
            ->when($role === 'siswa', fn($q) => $q->where('siswa_id', $user->id))
            ->latest()
            ->limit(5)
            ->get();

        return view('ebk.dashboard', compact('user', 'stats', 'recentTickets'));
    }
}
