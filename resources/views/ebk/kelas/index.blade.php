@extends('ebk.layout')
@section('title', 'Manajemen Kelas')
@section('page-title', 'Manajemen Kelas')

@section('content')
<div class="page-header-row">
  <div class="page-header" style="margin-bottom:0">
    <h2>Manajemen Kelas</h2>
    <p>Kelola data kelas dan pembagian Guru BK yang mengampu</p>
  </div>
  <button class="btn btn-primary" onclick="openModal('modal-kelas-add')"><i class="fas fa-plus"></i> Tambah Kelas</button>
</div>

<form method="GET" class="filter-bar">
  <input type="text" name="search" placeholder="Cari nama kelas..." value="{{ request('search') }}">
  <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Cari</button>
</form>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Kelas</th>
          <th>Guru BK Pengampu</th>
          <th>Jumlah Siswa</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($kelasList as $i => $k)
        <tr>
          <td>{{ $kelasList->firstItem() + $i }}</td>
          <td><b>{{ $k->name }}</b></td>
          <td>
            @if($k->guru)
              <div class="ticket-guru">
                <div class="ticket-guru-avatar">{{ $k->guru->initials() }}</div>
                <div class="ticket-guru-name">{{ $k->guru->name }}</div>
              </div>
            @else
              <span class="text-muted">— Belum ada guru —</span>
            @endif
          </td>
          <td>{{ $k->students_count ?? $k->students()->count() }} Siswa</td>
          <td class="action-btns">
            <button class="btn btn-secondary btn-sm" onclick="editKelas({{ $k->id }}, '{{ addslashes($k->name) }}', '{{ $k->guru_id }}')">
              <i class="fas fa-edit"></i>
            </button>
            <form method="POST" action="{{ route('ebk.kelas.destroy', $k) }}" onsubmit="return confirm('Hapus kelas {{ $k->name }}?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
            </form>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="5" class="empty-state" style="padding:32px">
            <i class="fas fa-chalkboard" style="display:block;font-size:32px;opacity:.3;margin-bottom:8px"></i>
            Tidak ada kelas ditemukan.
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div style="margin-top:16px">{{ $kelasList->links() }}</div>
</div>

<!-- Modal Tambah Kelas -->
<div class="modal-overlay" id="modal-kelas-add">
  <div class="modal">
    <div class="modal-header"><h3>Tambah Kelas</h3><button class="modal-close" onclick="closeModal('modal-kelas-add')">✕</button></div>
    <form method="POST" action="{{ route('ebk.kelas.store') }}">
      @csrf
      <div class="field-group">
        <label>Nama Kelas</label>
        <input type="text" name="name" placeholder="cth: XI IPA 1" required>
      </div>
      <div class="field-group">
        <label>Guru BK Pengampu</label>
        <select name="guru_id" required>
          <option value="">Pilih Guru BK</option>
          @foreach($guruList as $g)
            <option value="{{ $g->id }}">{{ $g->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('modal-kelas-add')">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit Kelas -->
<div class="modal-overlay" id="modal-kelas-edit">
  <div class="modal">
    <div class="modal-header"><h3>Edit Kelas</h3><button class="modal-close" onclick="closeModal('modal-kelas-edit')">✕</button></div>
    <form method="POST" id="form-edit-kelas">
      @csrf @method('PUT')
      <div class="field-group">
        <label>Nama Kelas</label>
        <input type="text" name="name" id="edit-name" required>
      </div>
      <div class="field-group">
        <label>Guru BK Pengampu</label>
        <select name="guru_id" id="edit-guru" required>
          <option value="">Pilih Guru BK</option>
          @foreach($guruList as $g)
            <option value="{{ $g->id }}">{{ $g->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('modal-kelas-edit')">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Perbarui</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function editKelas(id, name, guru_id) {
  document.getElementById('edit-name').value = name;
  document.getElementById('edit-guru').value = guru_id;
  document.getElementById('form-edit-kelas').action = '/ebk/kelas/' + id;
  openModal('modal-kelas-edit');
}
</script>
@endpush
@endsection
