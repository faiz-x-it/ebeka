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

        $query = Ticket::with(['siswa', 'guru', 'layanan']);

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
        $siswaList = User::where('role', 'siswa')->where('is_active', true)->get();

        return view('ebk.tickets.index', compact('tickets', 'layanans', 'guruList', 'siswaList'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        // Jika siswa, ambil guru_id otomatis dari kelasnya
        if ($user->isSiswa()) {
            $siswa = User::with('kelas')->find($user->id);
            $kelas = $siswa->kelas;
            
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
            'siswa_id'      => 'required|exists:users,id',
            'guru_id'       => 'required|exists:users,id',
            'layanan_id'    => 'required|exists:layanan_konseling,id',
            'judul'         => 'required|string|max:255',
            'deskripsi'     => 'required|string',
            'tindakan_siswa'=> 'nullable|string',
        ]);

        $data['kode']   = Ticket::generateKode();
        $data['status'] = 'menunggu';

        // Jika siswa membuat tiket sendiri
        if ($user->isSiswa()) {
            $data['siswa_id'] = $user->id;
        }

        $ticket = Ticket::create($data);

        // Notifikasi ke guru
        $notif = EbkNotification::create([
            'user_id' => $data['guru_id'],
            'judul'   => 'Tiket Baru Masuk',
            'pesan'   => "Siswa mengajukan konsultasi baru: {$data['judul']}",
            'tipe'    => 'info',
            'data'    => ['ticket_id' => $ticket->id, 'kode' => $ticket->kode],
        ]);
        broadcast(new NotificationSent($notif))->toOthers();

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
}
