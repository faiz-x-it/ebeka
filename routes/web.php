<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EBK\DashboardController;
use App\Http\Controllers\EBK\UserController;
use App\Http\Controllers\EBK\TicketController;
use App\Http\Controllers\EBK\ChatController;
use App\Http\Controllers\EBK\CatatanKonselingController;
use App\Http\Controllers\EBK\LayananKonselingController;
use App\Http\Controllers\EBK\RekapController;
use App\Http\Controllers\EBK\PengaturanController;
use App\Http\Controllers\EBK\NotificationController;
use App\Http\Controllers\EBK\HakAksesController;
use App\Http\Controllers\EBK\AsesmenController;

Route::get('/', function () {
    return redirect()->route('ebk.dashboard');
})->name('home');

Route::view('/ ', '/')
    ->middleware(['auth', 'verified'])
    ->name('/');

// ============================================================
// E-BK ROUTES — Semua diproteksi auth + role
// ============================================================
Route::prefix('ebk')->name('ebk.')->middleware(['auth'])->group(function () {

    // Dashboard (semua role)
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Hak Akses (superadmin only)
    Route::get('/hak-akses', [HakAksesController::class, 'index'])->name('hak-akses')->middleware('role:superadmin');
    Route::post('/hak-akses', [HakAksesController::class, 'store'])->name('hak-akses.store')->middleware('role:superadmin');

    // ---- Manajemen User (superadmin, admin) ----
    Route::prefix('users')->name('users.')->middleware('role:superadmin,admin')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
        Route::patch('/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('toggle-active');
    });

    // ---- Tiket Konsultasi (semua role kecuali superadmin mengatur) ----
    Route::prefix('tickets')->name('tickets.')->group(function () {
        Route::get('/', [TicketController::class, 'index'])->name('index');
        Route::post('/', [TicketController::class, 'store'])->name('store');
        Route::patch('/{ticket}/status', [TicketController::class, 'updateStatus'])->name('update-status');
        Route::delete('/{ticket}', [TicketController::class, 'destroy'])->name('destroy')->middleware('role:superadmin,admin');
        Route::get('/join/{invite_code}', [TicketController::class, 'joinGroup'])->name('join-group');
        Route::post('/{ticket}/members', [TicketController::class, 'addMember'])->name('add-member');
    });

    // ---- Chat Real-time ----
    Route::prefix('chat')->name('chat.')->group(function () {
        Route::get('/', [ChatController::class, 'index'])->name('index');
        Route::get('/{ticket}/messages', [ChatController::class, 'getMessages'])->name('messages');
        Route::post('/{ticket}/send', [ChatController::class, 'send'])->name('send');
    });

    // ---- Catatan Konseling (guru) ----
    Route::prefix('catatan')->name('catatan.')->middleware('role:guru')->group(function () {
        Route::get('/', [CatatanKonselingController::class, 'index'])->name('index');
        Route::post('/', [CatatanKonselingController::class, 'store'])->name('store');
        Route::put('/{catatan}', [CatatanKonselingController::class, 'update'])->name('update');
        Route::delete('/{catatan}', [CatatanKonselingController::class, 'destroy'])->name('destroy');
    });

    // ---- Kategori Layanan (superadmin, admin) ----
    Route::prefix('layanan')->name('layanan.')->middleware('role:superadmin,admin')->group(function () {
        Route::get('/', [LayananKonselingController::class, 'index'])->name('index');
        Route::post('/', [LayananKonselingController::class, 'store'])->name('store');
        Route::put('/{layanan}', [LayananKonselingController::class, 'update'])->name('update');
        Route::delete('/{layanan}', [LayananKonselingController::class, 'destroy'])->name('destroy');
    });

    // ---- Asesmen ----
    Route::prefix('asesmen')->name('asesmen.')->group(function () {
        Route::get('/', [AsesmenController::class, 'index'])->name('index')->middleware('role:superadmin,admin,guru');
        Route::get('/create', [AsesmenController::class, 'create'])->name('create')->middleware('role:superadmin,admin,guru');
        Route::post('/', [AsesmenController::class, 'store'])->name('store')->middleware('role:superadmin,admin,guru');
        Route::get('/{asesmen}/edit', [AsesmenController::class, 'edit'])->name('edit')->middleware('role:superadmin,admin,guru');
        Route::put('/{asesmen}', [AsesmenController::class, 'update'])->name('update')->middleware('role:superadmin,admin,guru');
        Route::delete('/{asesmen}', [AsesmenController::class, 'destroy'])->name('destroy')->middleware('role:superadmin,admin,guru');
        Route::patch('/{asesmen}/toggle-status', [AsesmenController::class, 'toggleStatus'])->name('toggle-status')->middleware('role:superadmin,admin,guru');
        Route::post('/{asesmen}/import-excel', [AsesmenController::class, 'importExcel'])->name('import-excel')->middleware('role:superadmin,admin,guru');

        Route::post('/{asesmen}/soal', [AsesmenController::class, 'storeSoal'])->name('store-soal')->middleware('role:superadmin,admin,guru');
        Route::put('/{asesmen}/soal/{soal}', [AsesmenController::class, 'updateSoal'])->name('update-soal')->middleware('role:superadmin,admin,guru');
        Route::delete('/{asesmen}/soal/{soal}', [AsesmenController::class, 'destroySoal'])->name('destroy-soal')->middleware('role:superadmin,admin,guru');

        Route::get('/isi', [AsesmenController::class, 'showActive'])->name('show-active')->middleware('role:siswa');
        Route::get('/isi/{asesmen}', [AsesmenController::class, 'fill'])->name('fill')->middleware('role:siswa');
        Route::post('/{asesmen}/responses', [AsesmenController::class, 'submitResponse'])->name('submit-response')->middleware('role:siswa');

        Route::get('/hasil', [AsesmenController::class, 'results'])->name('results')->middleware('role:superadmin,admin,guru');
        Route::get('/hasil/{response}', [AsesmenController::class, 'show'])->name('response.show')->middleware('role:superadmin,admin,guru');
    });

    // ---- Rekap Laporan (superadmin, admin, guru) ----
    Route::get('/rekap', [RekapController::class, 'index'])->name('rekap')->middleware('role:superadmin,admin,guru');

    // ---- Pengaturan Lembaga (superadmin, admin) ----
    Route::prefix('pengaturan')->name('pengaturan.')->middleware('role:superadmin,admin')->group(function () {
        Route::get('/', [PengaturanController::class, 'index'])->name('index');
        Route::post('/', [PengaturanController::class, 'update'])->name('update');
    });

    // ---- Notifikasi (JSON API) ----
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::get('/unread-count', [NotificationController::class, 'unreadCount'])->name('unread-count');
        Route::patch('/{notification}/read', [NotificationController::class, 'markRead'])->name('mark-read');
        Route::post('/mark-all-read', [NotificationController::class, 'markAllRead'])->name('mark-all-read');
    });

    // ---- Profil ----
    Route::get('/profil', function () {
        return view('ebk.profil.index', ['user' => auth()->user()->load('dataKelas')]);
    })->name('profil');

    Route::post('/profil', function (\Illuminate\Http\Request $request) {
        $user = auth()->user();
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'spesialisasi' => 'nullable|string|max:255',
            'jam_konsultasi' => 'nullable|string|max:100',
            'pendidikan' => 'nullable|string|max:100',
        ]);
        $user->update($data);
        return back()->with('success', 'Profil berhasil diperbarui.');
    })->name('profil.update');

    // ---- Siswa: Ajukan Konsultasi (siswa only) ----
    Route::get('/ajukan', function () {
        $guruList = \App\Models\User::where('role', 'guru')->where('is_active', true)->get();
        $layanans = \App\Models\LayananKonseling::where('is_active', true)->get();

        $myGuru = null;
        $user = auth()->user();
        if ($user && $user->kelas_id) {
            $kelas = \App\Models\Kelas::find($user->kelas_id);
            if ($kelas && $kelas->guru_id) {
                $myGuru = \App\Models\User::find($kelas->guru_id);
            }
        }

        return view('ebk.ajukan.index', compact('guruList', 'layanans', 'myGuru'));
    })->name('ajukan')->middleware('role:siswa');
});

require __DIR__ . '/settings.php';
