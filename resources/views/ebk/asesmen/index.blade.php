@extends('ebk.layout')

@section('page-title', 'Manajemen Asesmen')

@section('content')
<div class="page-header">
  <h2>Manajemen Asesmen</h2>
  <p>Kelola asesmen yang dapat ditampilkan kepada siswa.</p>
</div>

<div class="card mb-20">
  <div class="card-header">
    <div>
      <h3 class="card-title">Daftar Asesmen</h3>
      <p class="card-subtitle">Buat, edit, aktifkan, atau hapus asesmen sesuai kebutuhan.</p>
    </div>
    <a href="{{ route('ebk.asesmen.create') }}" class="btn btn-primary">Tambah Asesmen Baru</a>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Judul</th>
          <th>Kategori</th>
          <th>Status</th>
          <th>Jumlah Pertanyaan</th>
          <th>Dibuat</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($asesmens as $asesmen)
          <tr>
            <td>{{ $asesmen->title }}</td>
            <td>{{ $asesmen->assessment_type ?? '-' }}</td>
            <td>
              <span class="badge {{ $asesmen->is_active ? 'badge-success' : 'badge-warning' }}">
                {{ $asesmen->is_active ? 'Aktif' : 'Nonaktif' }}
              </span>
            </td>
            <td>{{ $asesmen->soalAsesmen->count() }}</td>
            <td>{{ $asesmen->created_at->format('d M Y') }}</td>
            <td class="action-btns">
              <a href="{{ route('ebk.asesmen.edit', $asesmen) }}" class="btn btn-secondary btn-sm">Edit</a>
              <form action="{{ route('ebk.asesmen.toggle-status', $asesmen) }}" method="POST" style="display:inline-block;">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-sm {{ $asesmen->is_active ? 'btn-danger' : 'btn-gold' }}">
                  {{ $asesmen->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                </button>
              </form>
              <form action="{{ route('ebk.asesmen.destroy', $asesmen) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus asesmen ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="text-muted">Belum ada asesmen. Tambahkan asesmen baru untuk mengaktifkannya kepada siswa.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-20">
    {{ $asesmens->links() }}
  </div>
</div>
@endsection
