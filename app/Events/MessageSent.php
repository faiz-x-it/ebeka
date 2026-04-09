<?php

namespace App\Events;

use App\Models\ChatMessage;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public ChatMessage $message)
    {
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('chat.' . $this->message->ticket_id),
        ];
    }

    public function broadcastWith(): array
    {
        $sender = $this->message->sender;
        return [
            'id'         => $this->message->id,
            'ticket_id'  => $this->message->ticket_id,
            'sender_id'  => $this->message->sender_id,
            'pesan'      => $this->message->pesan,
            'created_at' => $this->message->created_at->format('H:i'),
            'sender'     => [
                'name'    => $sender->name,
                'initials'=> $sender->initials(),
                'role'    => $sender->role,
            ],
        ];
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }
}
