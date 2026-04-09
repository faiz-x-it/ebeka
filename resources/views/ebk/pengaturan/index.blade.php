@extends('ebk.layout')
@section('title', 'Pengaturan Lembaga')
@section('page-title', 'Pengaturan Lembaga')

@section('content')
<div class="page-header">
  <h2>Pengaturan Lembaga</h2>
  <p>Konfigurasi informasi sekolah dan sistem</p>
</div>

<form method="POST" action="{{ route('ebk.pengaturan.update') }}">
  @csrf
  <div class="grid-2">
    <div class="card">
      <div class="card-header"><div class="card-title">Informasi Sekolah</div><button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save"></i> Simpan</button></div>
      <div class="field-group"><label>Nama Sekolah</label><input type="text" name="nama_sekolah" value="{{ $settings['nama_sekolah'] ?? '' }}"></div>
      <div class="field-group"><label>NPSN</label><input type="text" name="npsn" value="{{ $settings['npsn'] ?? '' }}"></div>
      <div class="field-group"><label>Alamat</label><textarea name="alamat">{{ $settings['alamat'] ?? '' }}</textarea></div>
      <div class="form-row">
        <div class="field-group"><label>No. Telepon</label><input type="text" name="no_telepon" value="{{ $settings['no_telepon'] ?? '' }}"></div>
        <div class="field-group"><label>Email Sekolah</label><input type="email" name="email_sekolah" value="{{ $settings['email_sekolah'] ?? '' }}"></div>
      </div>
      <div class="field-group"><label>Kepala Sekolah</label><input type="text" name="kepala_sekolah" value="{{ $settings['kepala_sekolah'] ?? '' }}"></div>
    </div>
    <div>
      <div class="card mb-20">
        <div class="card-header"><div class="card-title">Tahun Ajaran Aktif</div></div>
        <div class="field-group"><label>Tahun Ajaran</label><input type="text" name="tahun_ajaran" value="{{ $settings['tahun_ajaran'] ?? '' }}"></div>
        <div class="field-group"><label>Semester</label>
          <select name="semester">
            <option {{ ($settings['semester'] ?? '') === 'Semester Ganjil' ? 'selected' : '' }}>Semester Ganjil</option>
            <option {{ ($settings['semester'] ?? '') === 'Semester Genap' ? 'selected' : '' }}>Semester Genap</option>
          </select>
        </div>
      </div>
      <div class="card">
        <div class="card-header"><div class="card-title">Konfigurasi Sistem</div></div>
        <div style="display:flex;flex-direction:column;gap:12px">
          @foreach(['mode_rahasia'=>'Mode Rahasia Aktif','notifikasi_email'=>'Notifikasi Email','chat_realtime'=>'Chat Real-time'] as $key=>$label)
          <label style="display:flex;align-items:center;justify-content:space-between;padding:12px;background:var(--cream);border-radius:var(--radius-sm);cursor:pointer">
            <span style="font-size:14px;font-weight:500">{{ $label }}</span>
            <input type="checkbox" name="{{ $key }}" value="1" {{ ($settings[$key] ?? '0') == '1' ? 'checked' : '' }} style="accent-color:var(--teal);width:18px;height:18px">
          </label>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</form>
@endsection
