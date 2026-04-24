@extends('ebk.layout')
@php
  $activeRole = request('role');
  $pageTitle = match($activeRole) {
    'siswa' => 'Manajemen Siswa',
    'guru' => 'Manajemen Guru BK',
    'admin' => 'Manajemen Admin',
    'superadmin' => 'Manajemen Super Admin',
    default => 'Manajemen Pengguna'
  };
@endphp

@section('title', $pageTitle)
@section('page-title', $pageTitle)

@section('content')
<div class="page-header-row">
  <div class="page-header" style="margin-bottom:0">
    <h2>{{ $pageTitle }}</h2>
    <p>Kelola data {{ $activeRole ? $activeRole : 'semua pengguna' }} sistem</p>
  </div>
  <button class="btn btn-primary" onclick="openModal('modal-user-add')"><i class="fas fa-plus"></i> Tambah User</button>
</div>

<form method="GET" class="filter-bar">
  <input type="text" name="search" placeholder="Cari nama, NIS, email..." value="{{ request('search') }}">
  <select name="role" onchange="this.form.submit()">
    <option value="">Semua Role</option>
    @foreach(['superadmin'=>'Super Admin','admin'=>'Admin','guru'=>'Guru BK','siswa'=>'Siswa'] as $val => $lbl)
    <option value="{{ $val }}" {{ request('role')===$val?'selected':'' }}>{{ $lbl }}</option>
    @endforeach
  </select>
  <select name="kelas_id" onchange="this.form.submit()">
    <option value="">Semua Kelas</option>
    @foreach($kelasList as $k)
    <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->name }}</option>
    @endforeach
  </select>
  <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Cari</button>
</form>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead><tr><th>No</th><th>Nama</th><th>NIS/NIP</th><th>Role</th><th>Kelas</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
        @forelse($users as $i => $u)
        <tr>
          <td>{{ $users->firstItem() + $i }}</td>
          <td><b>{{ $u->name }}</b><br><span class="text-muted">{{ $u->email }}</span></td>
          <td>{{ $u->nis_nip ?? '—' }}</td>
          <td>
            <span class="badge {{ match($u->role){ 'superadmin'=>'badge-danger','admin'=>'badge-warning','guru'=>'badge-success',default=>'badge-info' } }}">
              {{ ucfirst($u->role) }}
            </span>
          </td>
          <td>{{ $u->dataKelas?->name ?? '—' }}</td>
          <td>
            <span class="badge {{ $u->is_active ? 'badge-success' : 'badge-danger' }}">
              {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
            </span>
          </td>
          <td class="action-btns">
            <button class="btn btn-secondary btn-sm" onclick="editUser({{ $u->id }}, '{{ addslashes($u->name) }}','{{ $u->email }}','{{ $u->role }}','{{ $u->nis_nip }}','{{ $u->kelas_id }}','{{ $u->no_hp }}')">
              <i class="fas fa-edit"></i>
            </button>
            @if($u->id !== auth()->id())
            <form method="POST" action="{{ route('ebk.users.destroy', $u) }}" onsubmit="return confirm('Hapus user {{ $u->name }}?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
            </form>
            @endif
          </td>
        </tr>
        @empty
        <tr><td colspan="7" class="empty-state" style="padding:32px"><i class="fas fa-users" style="display:block;font-size:32px;opacity:.3;margin-bottom:8px"></i>Tidak ada user ditemukan.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div style="margin-top:16px">{{ $users->links() }}</div>
</div>

<!-- Modal Tambah User -->
<div class="modal-overlay" id="modal-user-add">
  <div class="modal">
    <div class="modal-header"><h3>Tambah User</h3><button class="modal-close" onclick="closeModal('modal-user-add')">✕</button></div>
    <form method="POST" action="{{ route('ebk.users.store') }}">
      @csrf
      <div class="form-row">
        <div class="field-group"><label>Nama Lengkap</label><input type="text" name="name" required></div>
        <div class="field-group"><label>Email</label><input type="email" name="email" required></div>
      </div>
      <div class="form-row">
        <div class="field-group"><label>Password</label><input type="password" name="password" required minlength="8"></div>
        <div class="field-group"><label>NIS / NIP</label><input type="text" name="nis_nip"></div>
      </div>
      <div class="form-row">
        <div class="field-group"><label>Role</label>
          <select name="role" required>
            <option value="siswa" {{ $activeRole == 'siswa' ? 'selected' : '' }}>Siswa</option>
            <option value="guru" {{ $activeRole == 'guru' ? 'selected' : '' }}>Guru BK</option>
            <option value="admin" {{ $activeRole == 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="superadmin" {{ $activeRole == 'superadmin' ? 'selected' : '' }}>Super Admin</option>
          </select>
        </div>
        <div class="field-group"><label>Kelas</label>
          <select name="kelas_id">
            <option value="">Pilih Kelas</option>
            @foreach($kelasList as $k)
            <option value="{{ $k->id }}">{{ $k->name }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div class="field-group"><label>No. HP</label><input type="text" name="no_hp"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('modal-user-add')">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit User -->
<div class="modal-overlay" id="modal-user-edit">
  <div class="modal">
    <div class="modal-header"><h3>Edit User</h3><button class="modal-close" onclick="closeModal('modal-user-edit')">✕</button></div>
    <form method="POST" id="form-edit-user">
      @csrf @method('PUT')
      <div class="form-row">
        <div class="field-group"><label>Nama Lengkap</label><input type="text" name="name" id="edit-name" required></div>
        <div class="field-group"><label>Email</label><input type="email" name="email" id="edit-email" required></div>
      </div>
      <div class="form-row">
        <div class="field-group"><label>Password Baru <span style="color:var(--muted);font-weight:400">(kosongkan jika tidak diubah)</span></label><input type="password" name="password" minlength="8"></div>
        <div class="field-group"><label>NIS / NIP</label><input type="text" name="nis_nip" id="edit-nis"></div>
      </div>
      <div class="form-row">
        <div class="field-group"><label>Role</label>
          <select name="role" id="edit-role" required>
            <option value="siswa">Siswa</option>
            <option value="guru">Guru BK</option>
            <option value="admin">Admin</option>
            <option value="superadmin">Super Admin</option>
          </select>
        </div>
        <div class="field-group"><label>Kelas</label>
          <select name="kelas_id" id="edit-kelas">
            <option value="">Pilih Kelas</option>
            @foreach($kelasList as $k)
            <option value="{{ $k->id }}">{{ $k->name }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div class="field-group"><label>No. HP</label><input type="text" name="no_hp" id="edit-hp"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('modal-user-edit')">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Perbarui</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function editUser(id, name, email, role, nis, kelas, hp) {
  document.getElementById('edit-name').value = name || '';
  document.getElementById('edit-email').value = email || '';
  document.getElementById('edit-role').value = role || 'siswa';
  document.getElementById('edit-nis').value = nis || '';
  document.getElementById('edit-kelas').value = kelas || '';
  document.getElementById('edit-hp').value = hp || '';
  document.getElementById('form-edit-user').action = '{{ url("/ebk/users") }}/' + id;
  
  toggleKelasRequired('edit-role', 'edit-kelas');
  openModal('modal-user-edit');
}

function toggleKelasRequired(roleId, kelasId) {
  const roleSelect = document.getElementById(roleId);
  const kelasSelect = document.getElementById(kelasId);
  if (roleSelect && kelasSelect) {
    if (roleSelect.value === 'siswa') {
      kelasSelect.setAttribute('required', 'required');
    } else {
      kelasSelect.removeAttribute('required');
    }
  }
}

document.getElementById('edit-role').addEventListener('change', function() {
  toggleKelasRequired('edit-role', 'edit-kelas');
});

// For add modal too
document.querySelector('#modal-user-add select[name="role"]').addEventListener('change', function() {
  const kelasSelect = this.closest('form').querySelector('select[name="kelas_id"]');
  if (this.value === 'siswa') {
    kelasSelect.setAttribute('required', 'required');
  } else {
    kelasSelect.removeAttribute('required');
  }
});
</script>
@endpush
@endsection
