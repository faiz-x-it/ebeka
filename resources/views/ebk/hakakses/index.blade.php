@extends('ebk.layout')
@section('title', 'Hak Akses Menu')
@section('page-title', 'Hak Akses Menu')

@section('content')
<div class="page-header">
  <h2>Hak Akses Menu</h2>
  <p>Matriks pengaturan izin akses fitur dan visibilitas menu sistem</p>
</div>

<div class="card">
  <div class="card-header">
    <div class="card-title">Matriks Peran & Hak Akses</div>
    <div class="badge badge-info">Mode: Visual Statis</div>
  </div>
  <div class="info-box mb-20">
    <i class="fas fa-info-circle"></i>
    <span>Saat ini hak akses dikelola melalui middleware dan grup rute di <code>routes/web.php</code>. Halaman ini berfungsi sebagai referensi konfigurasi sistem yang sedang berjalan.</span>
  </div>
  <form action="{{ route('ebk.hak-akses.store') }}" method="POST">
    @csrf
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th style="width:220px">Menu / Fitur</th>
            @foreach($roles as $role)
              <th style="width:100px;text-align:center">{{ ucfirst($role) }}</th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          @foreach($permissions as $p)
          <tr>
            <td>
              <div style="font-weight:700;margin-bottom:2px">{{ $p->nama }}</div>
              <div style="font-size:12px;color:var(--muted)">{{ $p->deskripsi }}</div>
            </td>
            @foreach($roles as $role)
            <td style="text-align:center">
              <label class="switch">
                <input type="checkbox" name="permissions[{{ $p->slug }}][{{ $role }}]" {{ $p->roleMap[$role] ? 'checked' : '' }}>
                <span class="slider"></span>
              </label>
            </td>
            @endforeach
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="modal-footer" style="border:none;padding-top:30px">
      <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </div>
  </form>
</div>

@push('styles')
<style>
.switch { position: relative; display: inline-block; width: 40px; height: 20px; }
.switch input { opacity: 0; width: 0; height: 0; }
.slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .4s; border-radius: 20px; }
.slider:before { position: absolute; content: ""; height: 14px; width: 14px; left: 3px; bottom: 3px; background-color: white; transition: .4s; border-radius: 50%; }
input:checked + .slider { background-color: var(--teal); }
input:focus + .slider { box-shadow: 0 0 1px var(--teal); }
input:checked + .slider:before { transform: translateX(20px); }
</style>
@endpush

<div class="grid-2 mt-20">
  <div class="card">
    <div class="card-header"><div class="card-title">Kustomisasi Izin</div></div>
    <p class="text-muted mb-20">Fitur kustomisasi izin akses per akun sedang dalam pengembangan untuk versi mendatang.</p>
    <button class="btn btn-secondary btn-sm" disabled>Buka Editor Lanjutan</button>
  </div>
  <div class="card" style="background:var(--charcoal);color:#fff">
    <h3 style="font-family:'DM Serif Display',serif;margin-bottom:10px">Keamanan Sistem</h3>
    <p style="font-size:13px;opacity:0.7;line-height:1.6">Sistem E-BK menggunakan sistem otentikasi berlapis. Setiap permintaan diproses melalui <code>CheckRole</code> middleware sebelum akses diberikan ke data sensitif siswa.</p>
  </div>
</div>
@endsection
