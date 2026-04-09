<?php

use Illuminate\Support\Facades\Broadcast;

// Private channel for real-time chat per ticket
Broadcast::channel('chat.{ticketId}', function ($user, $ticketId) {
    $ticket = \App\Models\Ticket::find($ticketId);
    if (! $ticket) return false;
    return $user->id === $ticket->siswa_id || $user->id === $ticket->guru_id;
});

// Private channel for user notifications
Broadcast::channel('user.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});
