@extends('ebk.layout')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="page-header">
  <h2 id="dash-greeting">
    @if($user->isSiswa()) Halo, {{ explode(' ', $user->name)[0] }}! 👋
    @elseif($user->isGuru()) Dashboard Guru BK
    @elseif($user->isAdmin()) Dashboard Admin
    @else Dashboard Super Admin @endif
  </h2>
  <p>
    @if($user->isSiswa()) Selamat datang di layanan konseling online
    @elseif($user->isGuru()) Ringkasan aktivitas konseling kamu
    @elseif($user->isAdmin()) Kelola user dan tiket konsultasi
    @else Pantau seluruh aktivitas sistem E-BK @endif
  </p>
</div>

@if($user->isSiswa())
<div class="stats-grid" style="grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 28px;">
  <div class="card" style="display: flex; gap: 20px; align-items: center;">
    <div class="profile-hero-avatar" style="width: 64px; height: 64px; font-size: 24px; background: var(--teal);">{{ $user->initials() }}</div>
    <div>
      <h3 style="font-size: 18px; font-weight: 700;">{{ $user->name }}</h3>
      <p class="text-muted">{{ $user->nis_nip }} · Kelas {{ $user->kelas->name ?? '—' }}</p>
      <a href="{{ route('ebk.profil') }}" style="font-size: 12px; color: var(--teal); font-weight: 600; text-decoration: none; margin-top: 5px; display: inline-block;">Perbarui Profil <i class="fas fa-chevron-right" style="font-size: 10px;"></i></a>
    </div>
  </div>
  
  <div class="card">
    <div class="card-title" style="margin-bottom: 12px;">Guru BK Saya</div>
    @php 
      $assignedGuru = \App\Models\Ticket::where('siswa_id', $user->id)->whereNotNull('guru_id')->latest()->first()?->guru;
    @endphp
    @if($assignedGuru)
      <div style="display: flex; gap: 14px; align-items: center;">
        <div class="ticket-guru-avatar" style="width: 44px; height: 44px; font-size: 16px;">{{ $assignedGuru->initials() }}</div>
        <div>
          <h4 style="font-size: 15px; font-weight: 700;">{{ $assignedGuru->name }}</h4>
          <p class="text-muted" style="font-size: 12px;">{{ $assignedGuru->spesialisasi ?? 'Guru Pembimbing' }}</p>
        </div>
      </div>
    @else
      <div class="info-box" style="padding: 10px 14px; font-size: 12px;">
        <i class="fas fa-info-circle"></i>
        <span>Guru BK akan segera ditetapkan oleh sistem untuk menangani konsultasi kamu.</span>
      </div>
    @endif
  </div>
</div>
@endif

<div class="stats-grid">
  @foreach($stats as $s)
  <div class="stat-card {{ $s['cls'] }}">
    <div class="stat-icon"><i class="{{ $s['icon'] }}"></i></div>
    <div class="stat-info"><h3>{{ $s['val'] }}</h3><p>{{ $s['label'] }}</p></div>
  </div>
  @endforeach
</div>

<div class="grid-2">
  <div class="card">
    <div class="card-header">
      <div><div class="card-title">Tiket Terbaru</div><div class="card-subtitle">5 tiket terakhir</div></div>
      <a href="{{ route('ebk.tickets.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-right"></i> Lihat Semua</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Kode</th><th>{{ $user->isSiswa() ? 'Guru BK' : 'Siswa' }}</th><th>Layanan</th><th>Status</th></tr></thead>
        <tbody>
          @forelse($recentTickets as $t)
          <tr>
            <td><b>{{ $t->kode }}</b></td>
            <td>{{ $user->isSiswa() ? $t->guru->name : $t->siswa->name }}</td>
            <td>{{ $t->layanan->nama ?? '-' }}</td>
            <td><span class="badge {{ $t->badge_class }}">{{ $t->status_label }}</span></td>
          </tr>
          @empty
          <tr><td colspan="4" class="empty-state" style="padding:24px">Belum ada tiket.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><div class="card-title">Aktivitas Terkini</div></div>
    <div style="display:flex;flex-direction:column;gap:14px">
      @forelse($recentTickets->take(4) as $t)
      <div style="display:flex;gap:12px;align-items:flex-start">
        <div style="width:32px;height:32px;background:rgba(13,124,102,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--teal);font-size:13px;flex-shrink:0">
          <i class="fas fa-ticket-alt"></i>
        </div>
        <div>
          <p style="font-size:13px;font-weight:600;color:var(--charcoal)">{{ $t->judul }}</p>
          <p class="text-muted">{{ $t->created_at->diffForHumans() }} · {{ $t->layanan->nama ?? '-' }}</p>
        </div>
      </div>
      @empty
      <div class="empty-state" style="padding:24px"><i class="fas fa-history"></i>Belum ada aktivitas</div>
      @endforelse
    </div>
  </div>
</div>
@endsection
