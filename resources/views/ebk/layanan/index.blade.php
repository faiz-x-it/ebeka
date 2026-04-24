@extends('ebk.layout')
@section('title', 'Kategori Layanan')
@section('page-title', 'Kategori Layanan')

@section('content')
<div class="page-header-row">
  <div class="page-header" style="margin-bottom:0">
    <h2>Kategori Layanan</h2>
    <p>Kelola jenis layanan konseling yang tersedia</p>
  </div>
  <button class="btn btn-primary" onclick="openModal('modal-layanan')"><i class="fas fa-plus"></i> Tambah Kategori</button>
</div>

<div class="grid-3">
  @forelse($layanans as $l)
  <div class="card" style="border-top:4px solid {{ $l->warna }}">
    <div style="width:48px;height:48px;background:{{ $l->warna }}22;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;color:{{ $l->warna }};margin-bottom:14px">
      <i class="fas {{ $l->icon }}"></i>
    </div>
    <h4 style="font-weight:700;font-size:15px;margin-bottom:6px">{{ $l->nama }}</h4>
    <p class="text-muted" style="margin-bottom:12px;line-height:1.5">{{ $l->deskripsi }}</p>
    <div style="display:flex;justify-content:space-between;align-items:center">
      <span class="badge {{ $l->is_active ? 'badge-success' : 'badge-danger' }}">{{ $l->is_active ? 'Aktif' : 'Nonaktif' }}</span>
      <span class="text-muted" style="font-size:11px">{{ $l->tickets_count }} tiket</span>
      <div class="action-btns">
        <button class="btn btn-secondary btn-sm" onclick="editLayanan({{ $l->id }},'{{ addslashes($l->nama) }}','{{ addslashes($l->deskripsi) }}','{{ $l->icon }}','{{ $l->warna }}',{{ $l->is_active?1:0 }}, '{{ $l->jenis }}', {{ $l->allow_anonymous?1:0 }}, {{ $l->max_anggota ?? 'null' }})">
          <i class="fas fa-edit"></i>
        </button>
        <form method="POST" action="{{ route('ebk.layanan.destroy', $l) }}" onsubmit="return confirm('Hapus layanan ini?')">
          @csrf @method('DELETE')
          <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
        </form>
      </div>
    </div>
  </div>
  @empty
  <div style="grid-column:1/-1" class="empty-state card"><i class="fas fa-tags"></i>Belum ada kategori layanan.</div>
  @endforelse
</div>

<!-- Modal Tambah -->
<div class="modal-overlay" id="modal-layanan">
  <div class="modal">
    <div class="modal-header"><h3>Tambah Kategori Layanan</h3><button class="modal-close" onclick="closeModal('modal-layanan')">✕</button></div>
    <form method="POST" action="{{ route('ebk.layanan.store') }}">
      @csrf
      <div class="field-group"><label>Nama Kategori</label><input type="text" name="nama" required placeholder="Nama layanan konseling"></div>
      <div class="field-group"><label>Deskripsi</label><textarea name="deskripsi" placeholder="Penjelasan singkat..."></textarea></div>
      <div class="form-row">
        <div class="field-group"><label>Ikon (Font Awesome)</label><input type="text" name="icon" placeholder="fa-user" value="fa-comment"></div>
        <div class="field-group"><label>Warna Hex</label><input type="color" name="warna" value="#0d7c66" style="padding:4px;height:44px"></div>
      </div>
      <div class="form-row">
        <div class="field-group">
            <label>Jenis Layanan</label>
            <select name="jenis" class="form-control" onchange="toggleKelompok(this.value, 'add')">
                <option value="pribadi">Pribadi</option>
                <option value="kelompok">Kelompok</option>
            </select>
        </div>
        <div class="field-group" id="group-max-add" style="display:none">
            <label>Max Peserta</label>
            <input type="number" name="max_anggota" placeholder="5-10" min="2" max="50">
        </div>
      </div>
      <div class="field-group" style="margin-top:10px">
        <label style="display:flex;align-items:center;gap:10px;cursor:pointer">
            <input type="checkbox" name="allow_anonymous" value="1" style="width:18px;height:18px">
            <span style="font-size:14px">Izinkan Anonim (Pribadi) / Rahasia</span>
        </label>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('modal-layanan')">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit -->
<div class="modal-overlay" id="modal-layanan-edit">
  <div class="modal">
    <div class="modal-header"><h3>Edit Kategori</h3><button class="modal-close" onclick="closeModal('modal-layanan-edit')">✕</button></div>
    <form method="POST" id="form-edit-layanan">
      @csrf @method('PUT')
      <div class="field-group"><label>Nama Kategori</label><input type="text" name="nama" id="e-nama" required></div>
      <div class="field-group"><label>Deskripsi</label><textarea name="deskripsi" id="e-deskripsi"></textarea></div>
      <div class="form-row">
        <div class="field-group"><label>Ikon</label><input type="text" name="icon" id="e-icon"></div>
        <div class="field-group"><label>Warna</label><input type="color" name="warna" id="e-warna" style="padding:4px;height:44px"></div>
      </div>
      <div class="form-row">
        <div class="field-group">
            <label>Jenis Layanan</label>
            <select name="jenis" id="e-jenis" class="form-control" onchange="toggleKelompok(this.value, 'edit')">
                <option value="pribadi">Pribadi</option>
                <option value="kelompok">Kelompok</option>
            </select>
        </div>
        <div class="field-group" id="group-max-edit" style="display:none">
            <label>Max Peserta</label>
            <input type="number" name="max_anggota" id="e-max" min="2" max="50">
        </div>
      </div>
      <div class="field-group" style="margin-top:10px">
        <label style="display:flex;align-items:center;gap:10px;cursor:pointer">
            <input type="checkbox" name="allow_anonymous" id="e-anonymous" value="1" style="width:18px;height:18px">
            <span style="font-size:14px">Izinkan Anonim (Pribadi) / Rahasia</span>
        </label>
      </div>
      <div class="field-group"><label style="display:flex;align-items:center;justify-content:space-between;padding:12px;background:var(--cream);border-radius:var(--radius-sm)">
        <span style="font-size:14px;font-weight:500">Status Aktif</span>
        <input type="checkbox" name="is_active" id="e-active" value="1" style="accent-color:var(--teal);width:18px;height:18px">
      </label></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('modal-layanan-edit')">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Perbarui</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function editLayanan(id, nama, deskripsi, icon, warna, isActive, jenis, allowAnon, maxAnggota) {
  document.getElementById('e-nama').value = nama;
  document.getElementById('e-deskripsi').value = deskripsi;
  document.getElementById('e-icon').value = icon;
  document.getElementById('e-warna').value = warna;
  document.getElementById('e-active').checked = isActive == 1;
  document.getElementById('e-jenis').value = jenis;
  document.getElementById('e-anonymous').checked = allowAnon == 1;
  document.getElementById('e-max').value = maxAnggota;
  
  toggleKelompok(jenis, 'edit');
  
  document.getElementById('form-edit-layanan').action = '/ebk/layanan/' + id;
  openModal('modal-layanan-edit');
}

function toggleKelompok(val, context) {
    const el = document.getElementById(context === 'add' ? 'group-max-add' : 'group-max-edit');
    el.style.display = val === 'kelompok' ? 'block' : 'none';
}
</script>
@endpush
@endsection
