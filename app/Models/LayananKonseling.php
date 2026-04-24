<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LayananKonseling extends Model
{
    protected $table = 'layanan_konseling';

    protected $fillable = ['nama', 'deskripsi', 'icon', 'warna', 'is_active', 'jenis', 'allow_anonymous', 'max_anggota'];

    protected $casts = ['is_active' => 'boolean', 'allow_anonymous' => 'boolean', 'max_anggota' => 'integer'];

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'layanan_id');
    }
}
