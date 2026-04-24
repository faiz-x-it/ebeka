<?php

namespace App\Http\Controllers\EBK;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\Ticket;
use App\Models\User;
use App\Models\EbkNotification;
use App\Events\MessageSent;
use App\Events\NotificationSent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->isGuru()) {
            $tickets = Ticket::with(['siswa.dataKelas', 'layanan', 'chatMessages'])
                ->where('guru_id', $user->id)
                ->latest()
                ->get();
        } else {
            $tickets = Ticket::with(['guru', 'layanan', 'chatMessages'])
                ->where(function($q) use ($user) {
                    $q->where('siswa_id', $user->id)
                      ->orWhereHas('members', fn($mq) => $mq->where('user_id', $user->id));
                })
                ->latest()
                ->get();
        }

        // Support ?ticket=ID for direct ticket selection
        $activeTicket = null;
        if ($request->ticket) {
            $activeTicket = $tickets->firstWhere('id', $request->ticket);
        }
        if (! $activeTicket) {
            $activeTicket = $tickets->first();
        }

        $messages = $activeTicket
            ? $activeTicket->chatMessages()->with('sender')->oldest()->get()
            : collect();

        if ($activeTicket) {
            $activeTicket->chatMessages()
                ->where('sender_id', '!=', $user->id)
                ->where('dibaca', false)
                ->update(['dibaca' => true]);
        }

        $siswaList = $user->isGuru() ? User::where('role', 'siswa')->where('is_active', true)->get() : collect();

        return view('ebk.chat.index', compact('tickets', 'activeTicket', 'messages', 'siswaList'));
    }

    public function getMessages(Ticket $ticket)
    {
        $user = Auth::user();

        // Authorization
        $isMember = $ticket->members()->where('user_id', $user->id)->exists();
        if ($user->isSiswa() && $ticket->siswa_id !== $user->id && !$isMember) abort(403);
        if ($user->isGuru() && $ticket->guru_id !== $user->id) abort(403);

        $messages = $ticket->chatMessages()->with('sender')->oldest()->get();

        // Fitur Anonim: Pesan terhapus dari pengirim (siswa)
        if ($ticket->is_anonymous && $user->isSiswa()) {
            $messages = $messages->filter(function($msg) use ($user) {
                // Sembunyikan pesan jika dikirim oleh si siswa itu sendiri
                return $msg->sender_id !== $user->id;
            });
        }

        $messages = $messages->map(function ($msg) use ($user) {
            return [
                'id'         => $msg->id,
                'pesan'      => $msg->pesan,
                'sender_id'  => $msg->sender_id,
                'is_mine'    => $msg->sender_id === $user->id,
                'created_at' => $msg->created_at->format('H:i'),
                'sender'     => [
                    'name'     => $msg->sender->name,
                    'initials' => $msg->sender->initials(),
                    'role'     => $msg->sender->role,
                ],
            ];
        });

        // Mark as read
        $ticket->chatMessages()
            ->where('sender_id', '!=', $user->id)
            ->where('dibaca', false)
            ->update(['dibaca' => true]);

        return response()->json(['messages' => $messages]);
    }

    public function send(Request $request, Ticket $ticket)
    {
        $user = Auth::user();

        $isMember = $ticket->members()->where('user_id', $user->id)->exists();
        if ($user->isSiswa() && $ticket->siswa_id !== $user->id && !$isMember) abort(403);
        if ($user->isGuru() && $ticket->guru_id !== $user->id) abort(403);

        $request->validate(['pesan' => 'required|string|max:1000']);

        $message = ChatMessage::create([
            'ticket_id' => $ticket->id,
            'sender_id' => $user->id,
            'pesan'     => $request->pesan,
            'dibaca'    => false,
        ]);

        $message->load('sender');

        // Update ticket status to diproses saat Guru BK memberikan balasan
        if ($user->isGuru() && $ticket->status === 'menunggu') {
            $ticket->update(['status' => 'diproses']);
        }
        
        $ticket->touch();

        // Broadcast pesan real-time
        broadcast(new MessageSent($message))->toOthers();

        // Notifikasi ke penerima
        if ($user->isSiswa()) {
            // Jika siswa yang kirim, notif ke guru
            $recipientId = $ticket->guru_id;
            $notif = EbkNotification::create([
                'user_id' => $recipientId,
                'judul'   => 'Pesan Baru',
                'pesan'   => "Pesan baru di tiket {$ticket->kode}: " . substr($request->pesan, 0, 50) . '...',
                'tipe'    => 'info',
                'data'    => ['ticket_id' => $ticket->id],
            ]);
            broadcast(new NotificationSent($notif))->toOthers();
        } else {
            // Jika guru yang kirim, notif ke semua members (siswa yang tergabung)
            $recipients = $ticket->members()->where('user_id', '!=', $user->id)->get();
            
            // Juga notif ke siswa_id utama jika dia bukan member (meskipun harusnya dia member)
            if ($ticket->siswa_id && !$recipients->contains('id', $ticket->siswa_id)) {
                $recipients->push($ticket->siswa);
            }

            foreach ($recipients as $recipient) {
                $notif = EbkNotification::create([
                    'user_id' => $recipient->id,
                    'judul'   => 'Pesan Baru',
                    'pesan'   => "Pesan baru di tiket {$ticket->kode}: " . substr($request->pesan, 0, 50) . '...',
                    'tipe'    => 'info',
                    'data'    => ['ticket_id' => $ticket->id],
                ]);
                broadcast(new NotificationSent($notif))->toOthers();
            }
        }

        return response()->json([
            'id'         => $message->id,
            'pesan'      => $message->pesan,
            'sender_id'  => $message->sender_id,
            'is_mine'    => true,
            'created_at' => $message->created_at->format('H:i'),
            'sender'     => [
                'name'     => $user->name,
                'initials' => $user->initials(),
                'role'     => $user->role,
            ],
        ]);
    }
}
