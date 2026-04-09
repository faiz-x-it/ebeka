<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EbkNotification extends Model
{
    protected $table = 'ebk_notifications';

    protected $fillable = ['user_id', 'judul', 'pesan', 'tipe', 'is_read', 'data'];

    protected $casts = [
        'is_read' => 'boolean',
        'data'    => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
