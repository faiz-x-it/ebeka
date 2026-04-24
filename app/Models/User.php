<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\AsesmenResponse;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'nis_nip',
        'kelas',
        'no_hp',
        'is_active',
        'spesialisasi',
        'jam_konsultasi',
        'pendidikan',
    ];

    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    // Tickets: siswa membuat tiket
    public function ticketsSebagaiSiswa()
    {
        return $this->hasMany(Ticket::class, 'siswa_id');
    }

    // Tickets: guru menerima tiket
    public function ticketsSebagaiGuru()
    {
        return $this->hasMany(Ticket::class, 'guru_id');
    }

    // Catatan yang ditulis guru
    public function catatanKonseling()
    {
        return $this->hasMany(CatatanKonseling::class, 'guru_id');
    }

    public function asesmenResponses()
    {
        return $this->hasMany(AsesmenResponse::class, 'siswa_id');
    }

    // Notifikasi user
    public function ebkNotifications()
    {
        return $this->hasMany(EbkNotification::class, 'user_id');
    }

    public function sharedTickets()
    {
        return $this->belongsToMany(Ticket::class, 'ticket_members', 'user_id', 'ticket_id')->withTimestamps();
    }

    public function dataKelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function isRole(string $role): bool
    {
        return $this->role === $role;
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
    public function isGuru(): bool
    {
        return $this->role === 'guru';
    }
    public function isSiswa(): bool
    {
        return $this->role === 'siswa';
    }
}
