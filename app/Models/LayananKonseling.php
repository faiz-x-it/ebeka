<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LayananKonseling extends Model
{
    protected $table = 'layanan_konseling';

    protected $fillable = ['nama', 'deskripsi', 'icon', 'warna', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'layanan_id');
    }
}
