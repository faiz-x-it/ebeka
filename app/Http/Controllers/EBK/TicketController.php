<?php

namespace App\Http\Controllers\EBK;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\User;
use App\Models\LayananKonseling;
use App\Models\EbkNotification;
use App\Events\NotificationSent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Ticket::with(['siswa.dataKelas', 'guru', 'layanan']);

        if ($user->isSiswa()) {
            $query->where('siswa_id', $user->id);
        } elseif ($user->isGuru()) {
            $query->where('guru_id', $user->id);
        }

        if ($status = $request->status) {
            $query->where('status', $status);
        }
        if ($layanan = $request->layanan) {
            $query->where('layanan_id', $layanan);
        }
        if ($guru = $request->guru_id) {
            $query->where('guru_id', $guru);
        }
        if ($search = $request->search) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%$search%")
                  ->orWhere('kode', 'like', "%$search%")
                  ->orWhereHas('siswa', fn($sq) => $sq->where('name', 'like', "%$search%"));
            });
        }

        $tickets   = $query->latest()->paginate(12)->withQueryString();
        $layanans  = LayananKonseling::where('is_active', true)->get();
        $guruList  = User::where('role', 'guru')->where('is_active', true)->get();
        $siswaList = User::where('role', 'siswa')->where('is_active', true)->with('dataKelas')->get();

        return view('ebk.tickets.index', compact('tickets', 'layanans', 'guruList', 'siswaList'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        // Jika siswa, ambil guru_id otomatis dari kelasnya
        if ($user->isSiswa()) {
            $siswa = User::with('dataKelas')->find($user->id);
            $kelas = $siswa->dataKelas;
            
            if (!$kelas || !$kelas->guru_id) {
                $errorMsg = 'Kelas kamu belum memiliki Guru BK pengampu. Silakan hubungi admin.';
                if ($request->ajax()) {
                    return response()->json(['success' => false, 'message' => $errorMsg], 422);
                }
                return back()->with('error', $errorMsg);
            }
            
            $request->merge([
                'siswa_id' => $user->id,
                'guru_id'  => $kelas->guru_id
            ]);
        }

        $data = $request->validate([
            'siswa_id'      => 'nullable|exists:users,id',
            'guru_id'       => 'required|exists:users,id',
            'layanan_id'    => 'required|exists:layanan_konseling,id',
            'judul'         => 'required|string|max:255',
            'deskripsi'     => 'required|string',
            'tindakan_siswa'=> 'nullable|string',
            'is_anonymous'  => 'boolean',
        ]);

        $layanan = LayananKonseling::find($data['layanan_id']);

        // Jika layanan pribadi, harus ada siswa_id (kecuali guru yang buat dan mengosongkannya, tapi biasanya layanan pribadi butuh target)
        if ($layanan->jenis === 'pribadi' && empty($data['siswa_id']) && !$user->isSiswa()) {
             // Opsional: Guru bisa saja buat tiket pribadi kosong? Tapi biasanya tidak.
             // Untuk saat ini kita biarkan nullable di DB, tapi validasi butuh jika pribadi.
             if (empty($data['siswa_id'])) {
                 return back()->with('error', 'Layanan pribadi memerlukan target siswa.');
             }
        }
        
        $data['kode']   = Ticket::generateKode();
        $data['status'] = 'menunggu';
        $data['is_anonymous'] = $request->boolean('is_anonymous', false) && ($layanan->allow_anonymous ?? false);

        // Jika layanan kelompok, buat invite_code
        if ($layanan->jenis === 'kelompok') {
            $data['invite_code'] = \Illuminate\Support\Str::random(10);
        }

        $ticket = Ticket::create($data);

        // Tambahkan pengaju ke members jika dia siswa
        if (!empty($data['siswa_id'])) {
            $ticket->members()->attach($data['siswa_id']);
        }

        // Notifikasi ke target (guru/siswa)
        // Jika siswa yang buat (notif ke guru)
        if ($user->isSiswa()) {
            $notif = EbkNotification::create([
                'user_id' => $data['guru_id'],
                'judul'   => 'Tiket Baru Masuk',
                'pesan'   => "Siswa mengajukan konsultasi baru: {$data['judul']}",
                'tipe'    => 'info',
                'data'    => ['ticket_id' => $ticket->id, 'kode' => $ticket->kode],
            ]);
            broadcast(new NotificationSent($notif))->toOthers();
        } else {
            // Jika guru yang buat (notif ke siswa jika ada)
            if (!empty($data['siswa_id'])) {
                $notif = EbkNotification::create([
                    'user_id' => $data['siswa_id'],
                    'judul'   => 'Tiket Konsultasi Baru',
                    'pesan'   => "Guru BK membuat tiket konsultasi untukmu: {$data['judul']}",
                    'tipe'    => 'info',
                    'data'    => ['ticket_id' => $ticket->id],
                ]);
                broadcast(new NotificationSent($notif))->toOthers();
            }
        }

        if ($request->ajax()) {
            return response()->json(['success' => true, 'ticket' => $ticket->load(['siswa', 'guru', 'layanan'])]);
        }

        return back()->with('success', "Tiket {$ticket->kode} berhasil dibuat.");
    }

    public function updateStatus(Request $request, Ticket $ticket)
    {
        $request->validate(['status' => 'required|in:menunggu,diproses,selesai', 'kesimpulan_akhir' => 'nullable|string']);
        $ticket->update($request->only('status', 'kesimpulan_akhir'));

        // Notifikasi ke siswa
        if ($ticket->status === 'selesai') {
            $notif = EbkNotification::create([
                'user_id' => $ticket->siswa_id,
                'judul'   => 'Konsultasi Selesai',
                'pesan'   => "Tiket {$ticket->kode} telah diselesaikan oleh Guru BK.",
                'tipe'    => 'success',
                'data'    => ['ticket_id' => $ticket->id],
            ]);
            broadcast(new NotificationSent($notif))->toOthers();
        }

        return back()->with('success', 'Status tiket diperbarui.');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return back()->with('success', 'Tiket berhasil dihapus.');
    }

    public function joinGroup($invite_code)
    {
        $user = Auth::user();
        if (!$user->isSiswa()) {
            return redirect()->route('ebk.dashboard')->with('error', 'Hanya siswa yang bisa bergabung ke kelompok.');
        }

        $ticket = Ticket::where('invite_code', $invite_code)->firstOrFail();

        // Cek apakah sudah jadi member
        if ($ticket->members()->where('user_id', $user->id)->exists() || $ticket->siswa_id === $user->id) {
            return redirect()->route('ebk.chat.index', ['ticket' => $ticket->id])->with('info', 'Kamu sudah tergabung dalam kelompok ini.');
        }

        // Cek kapasitas
        $max = $ticket->layanan->max_anggota ?? 10;
        if ($ticket->members()->count() >= $max) {
            return redirect()->route('ebk.dashboard')->with('error', 'Maaf, kelompok sudah penuh.');
        }

        $ticket->members()->attach($user->id);

        return redirect()->route('ebk.chat.index', ['ticket' => $ticket->id])->with('success', 'Berhasil bergabung ke kelompok.');
    }

    public function addMember(Request $request, Ticket $ticket)
    {
        $request->validate(['user_id' => 'required|exists:users,id']);

        // Only Guru/Admin can add members
        if (!auth()->user()->isGuru() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        // Cek apakah sudah jadi member
        if ($ticket->members()->where('user_id', $request->user_id)->exists()) {
            return back()->with('error', 'Siswa sudah ada dalam kelompok.');
        }

        // Cek kapasitas
        $max = $ticket->layanan->max_anggota ?? 10;
        if ($ticket->members()->count() >= $max) {
            return back()->with('error', 'Kapasitas kelompok sudah penuh.');
        }

        $ticket->members()->attach($request->user_id);

        return back()->with('success', 'Anggota berhasil ditambahkan.');
    }
}
