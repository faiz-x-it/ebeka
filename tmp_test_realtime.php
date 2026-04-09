<?php

use App\Models\User;
use App\Models\Ticket;
use App\Models\ChatMessage;
use App\Models\EbkNotification;
use App\Events\MessageSent;
use App\Events\NotificationSent;

// Simulasikan pesan dari Siswa Rafi ke Guru Hendra di Tiket 1
$ticket = Ticket::find(1);
$sender = User::where('email', 'rafi@ebk.test')->first();

if ($ticket && $sender) {
    $message = ChatMessage::create([
        'ticket_id' => $ticket->id,
        'sender_id' => $sender->id,
        'pesan'     => 'Halo Pak, ini pesan uji coba real-time ' . now()->format('H:i:s'),
        'dibaca'    => false,
    ]);

    $ticket->touch();
    
    // Broadcast
    broadcast(new MessageSent($message));
    
    $notif = EbkNotification::create([
        'user_id' => $ticket->guru_id,
        'judul'   => 'Pesan Baru',
        'pesan'   => "Pesan baru di tiket {$ticket->kode}: " . $message->pesan,
        'tipe'    => 'info',
        'data'    => ['ticket_id' => $ticket->id],
    ]);
    broadcast(new NotificationSent($notif));
    
    echo "Pesan berhasil di-simulasi dan di-broadcast.";
} else {
    echo "Gagal: Tiket atau Pengirim tidak ditemukan.";
}
