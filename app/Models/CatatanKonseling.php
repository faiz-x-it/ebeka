<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatatanKonseling extends Model
{
    protected $table = 'catatan_konseling';

    protected $fillable = ['guru_id', 'siswa_id', 'ticket_id', 'tanggal', 'judul', 'masalah', 'tindakan'];

    protected $casts = ['tanggal' => 'date'];

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}
