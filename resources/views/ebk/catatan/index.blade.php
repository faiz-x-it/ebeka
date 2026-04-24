@extends('ebk.layout')
@section('title', 'Catatan Konseling')
@section('page-title', 'Catatan Konseling')

@section('content')
<div class="page-header-row">
  <div class="page-header" style="margin-bottom:0">
    <h2>Catatan Konseling</h2>
    <p>Riwayat catatan konseling siswa</p>
  </div>
  <button class="btn btn-primary" onclick="openModal('modal-catatan')"><i class="fas fa-plus"></i> Tambah Catatan</button>
</div>

<form method="GET" class="filter-bar">
  <input type="text" name="search" placeholder="Cari nama siswa..." value="{{ request('search') }}">
  <select name="bulan" onchange="this.form.submit()">
    <option value="">Semua Bulan</option>
    @foreach(['1'=>'Januari','2'=>'Februari','3'=>'Maret','4'=>'April','5'=>'Mei','6'=>'Juni','7'=>'Juli','8'=>'Agustus','9'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'] as $n=>$l)
    <option value="{{ $n }}" {{ request('bulan')==$n?'selected':'' }}>{{ $l }}</option>
    @endforeach
  </select>
  <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Cari</button>
</form>

<div class="catatan-grid" x-data="{ activeCat: null }">
  @forelse($catatans as $c)
  <div class="catatan-item" :class="{ 'active': activeCat === {{ $c->id }} }" style="cursor:pointer; transition: all .3s ease;" @click="activeCat = (activeCat === {{ $c->id }} ? null : {{ $c->id }})">
    <div class="catatan-date" style="align-self: flex-start;">
      <div class="day">{{ $c->tanggal->format('d') }}</div>
      <div class="month">{{ $c->tanggal->format('M') }}</div>
    </div>
    <div class="catatan-content">
      <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
          <h4 style="font-size: 16px;">{{ $c->judul }}</h4>
          <div class="siswa"><i class="fas fa-user-circle"></i> {{ $c->siswa->name }} · {{ $c->siswa->dataKelas?->name ?? '—' }}</div>
        </div>
        <i class="fas fa-chevron-down" style="transition: transform .3s;" :style="activeCat === {{ $c->id }} ? 'transform: rotate(180deg)' : ''"></i>
      </div>
      
      <div x-show="activeCat === {{ $c->id }}" x-collapse x-cloak style="margin-top: 15px; padding-top: 15px; border-top: 1px dashed var(--cream-dark);">
        <div class="catatan-label">Masalah</div>
        <p style="margin-bottom: 12px;">{{ $c->masalah }}</p>
        <div class="catatan-label">Tindakan</div>
        <p>{{ $c->tindakan }}</p>
      </div>
    </div>
    <div class="action-btns" @click.stop>
      <button class="btn btn-secondary btn-sm" title="Edit" onclick="editCatatan({{ $c->id }}, '{{ $c->siswa_id }}', '{{ $c->tanggal->format('Y-m-d') }}', '{{ addslashes($c->judul) }}', '{{ addslashes($c->masalah) }}', '{{ addslashes($c->tindakan) }}')">
        <i class="fas fa-edit"></i>
      </button>
      <form method="POST" action="{{ route('ebk.catatan.destroy', $c) }}" onsubmit="return confirm('Hapus catatan ini?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></button>
      </form>
    </div>
  </div>
  @empty
  <div class="empty-state card"><i class="fas fa-notes-medical"></i>Belum ada catatan konseling.</div>
  @endforelse
</div>
<div style="margin-top:20px">{{ $catatans->links() }}</div>

<!-- Modal Tambah -->
<div class="modal-overlay" id="modal-catatan">
  <div class="modal">
    <div class="modal-header"><h3>Tambah Catatan Konseling</h3><button class="modal-close" onclick="closeModal('modal-catatan')">✕</button></div>
    <form method="POST" action="{{ route('ebk.catatan.store') }}">
      @csrf
      <div class="form-row">
        <div class="field-group"><label>Tanggal</label><input type="date" name="tanggal" required value="{{ date('Y-m-d') }}"></div>
        <div class="field-group"><label>Nama Siswa</label>
          <select name="siswa_id" required>
            <option value="">Pilih siswa...</option>
            @foreach($siswaList as $s)
            <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->dataKelas?->name ?? '—' }})</option>
            @endforeach
          </select>
        </div>
      </div>
      <div class="field-group"><label>Judul</label><input type="text" name="judul" required placeholder="Judul catatan..."></div>
      <div class="field-group"><label>Masalah / Permasalahan</label><textarea name="masalah" required placeholder="Deskripsikan masalah..."></textarea></div>
      <div class="field-group"><label>Tindakan yang Dilakukan</label><textarea name="tindakan" required placeholder="Tindakan, teknik, atau intervensi..."></textarea></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('modal-catatan')">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Catatan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit -->
<div class="modal-overlay" id="modal-catatan-edit">
  <div class="modal">
    <div class="modal-header"><h3>Edit Catatan</h3><button class="modal-close" onclick="closeModal('modal-catatan-edit')">✕</button></div>
    <form method="POST" id="form-edit-catatan">
      @csrf @method('PUT')
      <div class="form-row">
        <div class="field-group"><label>Tanggal</label><input type="date" name="tanggal" id="edit-cat-tanggal" required></div>
        <div class="field-group"><label>Nama Siswa</label>
          <select name="siswa_id" id="edit-cat-siswa" required>
            @foreach($siswaList as $s)
            <option value="{{ $s->id }}">{{ $s->name }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div class="field-group"><label>Judul</label><input type="text" name="judul" id="edit-cat-judul" required></div>
      <div class="field-group"><label>Masalah</label><textarea name="masalah" id="edit-cat-masalah" required></textarea></div>
      <div class="field-group"><label>Tindakan</label><textarea name="tindakan" id="edit-cat-tindakan" required></textarea></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('modal-catatan-edit')">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Perbarui</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function editCatatan(id, siswaId, tanggal, judul, masalah, tindakan) {
  document.getElementById('edit-cat-siswa').value = siswaId;
  document.getElementById('edit-cat-tanggal').value = tanggal;
  document.getElementById('edit-cat-judul').value = judul;
  document.getElementById('edit-cat-masalah').value = masalah;
  document.getElementById('edit-cat-tindakan').value = tindakan;
  document.getElementById('form-edit-catatan').action = '/ebk/catatan/' + id;
  openModal('modal-catatan-edit');
}
</script>
@endpush
@endsection
