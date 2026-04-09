<?php

namespace App\Events;

use App\Models\EbkNotification;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NotificationSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public EbkNotification $notification)
    {
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('user.' . $this->notification->user_id),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'id'      => $this->notification->id,
            'judul'   => $this->notification->judul,
            'pesan'   => $this->notification->pesan,
            'tipe'    => $this->notification->tipe,
            'data'    => $this->notification->data,
        ];
    }

    public function broadcastAs(): string
    {
        return 'notification.sent';
    }
}
