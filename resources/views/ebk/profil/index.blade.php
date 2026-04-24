@extends('ebk.layout')
@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('content')
<div class="page-header">
  <h2>Profil Saya</h2>
  <p>Informasi identitas dan pengaturan akun</p>
</div>

<div class="grid-2">
  <!-- Info Profil -->
  <div class="card">
    <div class="card-header"><div class="card-title">Informasi Identitas</div></div>
    <form action="{{ route('ebk.profil.update') }}" method="POST">
      @csrf
      <div class="field-group">
        <label>Nama Lengkap</label>
        <input type="text" name="name" value="{{ $user->name }}" required>
      </div>
      <div class="field-group">
        <label>Email (Read only)</label>
        <input type="email" value="{{ $user->email }}" readonly style="background: var(--cream);">
      </div>
      <div class="form-row">
        <div class="field-group">
          <label>{{ $user->isSiswa() ? 'NIS' : 'NIP' }}</label>
          <input type="text" value="{{ $user->nis_nip }}" readonly style="background: var(--cream);">
        </div>
        <div class="field-group">
          <label>No. HP</label>
          <input type="text" name="no_hp" value="{{ $user->no_hp }}" placeholder="Contoh: 0812...">
        </div>
      </div>
      
      @if($user->isGuru())
        <div class="field-group">
          <label>Spesialisasi</label>
          <input type="text" name="spesialisasi" value="{{ $user->spesialisasi }}" placeholder="Contoh: Masalah Sosial & Karir">
        </div>
        <div class="form-row">
          <div class="field-group">
            <label>Jam Konsultasi</label>
            <input type="text" name="jam_konsultasi" value="{{ $user->jam_konsultasi }}" placeholder="Contoh: 08:00 - 14:00">
          </div>
          <div class="field-group">
            <label>Pendidikan Terakhir</label>
            <input type="text" name="pendidikan" value="{{ $user->pendidikan }}" placeholder="S1 Bimbingan Konseling">
          </div>
        </div>
      @endif

      @if($user->isSiswa())
        <div class="field-group">
          <label>Kelas</label>
          <input type="text" value="{{ $user->dataKelas?->name ?? '—' }}" readonly style="background: var(--cream);">
        </div>
      @endif

      <div style="margin-top: 10px;">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Perbarui Profil</button>
      </div>
    </form>
  </div>

  <!-- Keamanan -->
  <div class="card">
    <div class="card-header"><div class="card-title">Pusat Keamanan</div></div>
    <div class="info-box mb-20">
      <i class="fas fa-shield-alt"></i>
      <span>Pastikan password kamu kuat dan sulit ditebak untuk menjaga kerahasiaan data konsultasi.</span>
    </div>

    @if($errors->any())
      <div class="alert-success" style="border-left-color: var(--danger); background: rgba(192,57,43,0.05); color: var(--danger); margin-bottom: 20px;">
        <ul style="margin-left: 15px;">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('ebk.profil.password.update') }}" method="POST">
      @csrf
      <div class="field-group">
        <label>Password Saat Ini</label>
        <input type="password" name="current_password" required placeholder="••••••••">
      </div>
      <div class="field-group">
        <label>Password Baru</label>
        <input type="password" name="password" required placeholder="Minimal 8 karakter">
      </div>
      <div class="field-group">
        <label>Konfirmasi Password Baru</label>
        <input type="password" name="password_confirmation" required placeholder="Ulangi password baru">
      </div>
      <div style="margin-top: 10px;">
        <button type="submit" class="btn btn-gold"><i class="fas fa-key"></i> Ganti Password</button>
      </div>
    </form>
  </div>
</div>
@endsection
