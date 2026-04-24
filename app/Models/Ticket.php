<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'kode', 'siswa_id', 'guru_id', 'layanan_id',
        'judul', 'deskripsi', 'tindakan_siswa',
        'status', 'kesimpulan_akhir',
        'is_anonymous', 'invite_code',
    ];

    protected $casts = [
        'is_anonymous' => 'boolean',
    ];

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function layanan()
    {
        return $this->belongsTo(LayananKonseling::class, 'layanan_id');
    }

    public function chatMessages()
    {
        return $this->hasMany(ChatMessage::class, 'ticket_id');
    }

    public function catatanKonseling()
    {
        return $this->hasMany(CatatanKonseling::class, 'ticket_id');
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'ticket_members', 'ticket_id', 'user_id')->withTimestamps();
    }

    public function isKelompok(): bool
    {
        return $this->layanan->jenis === 'kelompok';
    }

    public static function generateKode(): string
    {
        $year = now()->year;
        $last = static::whereYear('created_at', $year)->max('id');
        $seq = str_pad(($last ?? 0) + 1, 3, '0', STR_PAD_LEFT);
        return "TK-{$year}-{$seq}";
    }

    public function getBadgeClassAttribute(): string
    {
        return match($this->status) {
            'menunggu' => 'badge-warning',
            'diproses' => 'badge-info',
            'selesai'  => 'badge-success',
            default    => 'badge-info',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'menunggu' => 'Menunggu',
            'diproses' => 'Diproses',
            'selesai'  => 'Selesai',
            default    => ucfirst($this->status),
        };
    }
}
