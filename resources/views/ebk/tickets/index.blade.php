@extends('ebk.layout')
@section('title', 'Tiket Konsultasi')
@section('page-title', auth()->user()->isSiswa() ? 'Konsultasi Saya' : 'Tiket Konsultasi')

@section('content')
<div class="page-header-row">
  <div class="page-header" style="margin-bottom:0">
    <h2>{{ auth()->user()->isSiswa() ? 'Konsultasi Saya' : 'Manajemen Tiket' }}</h2>
    <p>{{ auth()->user()->isSiswa() ? 'Kelola tiket konsultasi kamu' : 'Daftar semua tiket konsultasi siswa' }}</p>
  </div>
  @if(auth()->user()->isSiswa())
    <a href="{{ route('ebk.ajukan') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Ajukan Konsultasi</a>
  @elseif(!auth()->user()->isSiswa())
    <button class="btn btn-primary" onclick="openModal('modal-ticket')"><i class="fas fa-plus"></i> Tambah Tiket</button>
  @endif
</div>

@if(auth()->user()->isSiswa())
  <div class="warning-box mb-20"><i class="fas fa-lock"></i><span>Semua konsultasi bersifat <b>rahasia</b>. Hanya kamu dan Guru BK yang dapat melihat isi percakapan.</span></div>
@endif

<form method="GET" class="filter-bar">
  <input type="text" name="search" placeholder="{{ auth()->user()->isSiswa() ? 'Cari tiket...' : 'Cari tiket, nama siswa...' }}" value="{{ request('search') }}">
  <select name="status" onchange="this.form.submit()">
    <option value="">Semua Status</option>
    @foreach(['menunggu'=>'Menunggu','diproses'=>'Diproses','selesai'=>'Selesai'] as $v=>$l)
    <option value="{{ $v }}" {{ request('status')===$v?'selected':'' }}>{{ $l }}</option>
    @endforeach
  </select>
  @if(!auth()->user()->isSiswa())
  <select name="layanan_id" onchange="this.form.submit()">
    <option value="">Semua Layanan</option>
    @foreach($layanans as $l)
    <option value="{{ $l->id }}" {{ request('layanan_id')==$l->id?'selected':'' }}>{{ $l->nama }}</option>
    @endforeach
  </select>
  @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
  <select name="guru_id" onchange="this.form.submit()">
    <option value="">Semua Guru BK</option>
    @foreach($guruList as $g)
    <option value="{{ $g->id }}" {{ request('guru_id')==$g->id?'selected':'' }}>{{ $g->name }}</option>
    @endforeach
  </select>
  @endif
  @endif
  <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Cari</button>
</form>

<div x-data="{ viewType: localStorage.getItem('ticketView') || 'cards' }" x-init="$watch('viewType', val => localStorage.setItem('ticketView', val))">
  <div style="display: flex; gap: 8px; margin-bottom: 20px; background: var(--cream-dark); padding: 4px; border-radius: var(--radius-sm); width: fit-content;">
    <button @click="viewType = 'cards'" :class="viewType === 'cards' ? 'bg-white shadow-sm' : 'text-muted'" style="padding: 6px 12px; border-radius: 6px; border: none; font-size: 13px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 6px; transition: all .2s; background: none;">
      <i class="fas fa-th-large"></i> Cards
    </button>
    <button @click="viewType = 'table'" :class="viewType === 'table' ? 'bg-white shadow-sm' : 'text-muted'" style="padding: 6px 12px; border-radius: 6px; border: none; font-size: 13px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 6px; transition: all .2s; background: none;">
      <i class="fas fa-list"></i> Table
    </button>
  </div>

  <div x-show="viewType === 'cards'" class="ticket-grid" x-cloak>
  @forelse($tickets as $ticket)
  <div class="ticket-card {{ $ticket->status }}">
    <div class="ticket-meta">
      <span class="ticket-id">{{ $ticket->kode }}</span>
      <span class="badge {{ $ticket->badge_class }}">{{ $ticket->status_label }}</span>
    </div>
    <div class="ticket-title">{{ $ticket->judul }}</div>
    <div class="ticket-desc">{{ $ticket->deskripsi }}</div>
    <div class="ticket-footer">
      <div class="ticket-guru">
        <div class="ticket-guru-avatar">{{ auth()->user()->isSiswa() ? ($ticket->guru->initials() ?? 'BK') : ($ticket->siswa ? $ticket->siswa->initials() : 'G') }}</div>
        <div class="ticket-guru-name">{{ auth()->user()->isSiswa() ? ($ticket->guru->name ?? 'Guru BK') : ($ticket->siswa ? $ticket->siswa->name : '(Room Kelompok)') }}</div>
      </div>
      <div class="action-btns">
        @if($ticket->status !== 'selesai')
          <a href="{{ route('ebk.chat.index') }}?ticket={{ $ticket->id }}" class="btn btn-primary btn-sm">
            <i class="fas fa-{{ auth()->user()->isSiswa() ? 'comments' : 'reply' }}"></i>
            {{ auth()->user()->isSiswa() ? 'Chat' : 'Balas' }}
          </a>
        @else
          <a href="{{ route('ebk.chat.index') }}?ticket={{ $ticket->id }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-eye"></i> Lihat
          </a>
        @endif

        @if(auth()->user()->isGuru() && $ticket->status !== 'selesai')
          <button class="btn btn-gold btn-sm" onclick="selesaikan({{ $ticket->id }})">
            <i class="fas fa-check-double"></i>
          </button>
        @endif

        @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
          <form method="POST" action="{{ route('ebk.tickets.destroy', $ticket) }}" onsubmit="return confirm('Hapus tiket ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
          </form>
        @endif
      </div>
    </div>
  </div>
  @empty
  <div style="grid-column:1/-1" class="empty-state card">
    <i class="fas fa-ticket-alt"></i>Belum ada tiket.
  </div>
  @endforelse
  </div>

  <div x-show="viewType === 'table'" class="card" x-cloak>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Kode</th>
            <th>Judul</th>
            <th>{{ auth()->user()->isSiswa() ? 'Guru BK' : 'Siswa' }}</th>
            <th>Layanan</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($tickets as $ticket)
          <tr>
            <td><span class="ticket-id" style="font-size: 12px;">{{ $ticket->kode }}</span></td>
            <td><div style="font-weight: 600; font-size: 14px; max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $ticket->judul }}</div></td>
            <td>{{ auth()->user()->isSiswa() ? ($ticket->guru->name ?? 'Belum ditetapkan') : ($ticket->siswa ? $ticket->siswa->name : '(Kelompok)') }}</td>
            <td>{{ $ticket->layanan->nama ?? '-' }}</td>
            <td><span class="badge {{ $ticket->badge_class }}">{{ $ticket->status_label }}</span></td>
            <td>
              <div class="action-btns">
                <a href="{{ route('ebk.chat.index') }}?ticket={{ $ticket->id }}" class="btn btn-secondary btn-sm" title="Buka Percakapan">
                  <i class="fas fa-comments"></i>
                </a>
                @if(auth()->user()->isGuru() && $ticket->status !== 'selesai')
                <button class="btn btn-gold btn-sm" title="Tandai Selesai" onclick="selesaikan({{ $ticket->id }})">
                  <i class="fas fa-check-double"></i>
                </button>
                @endif
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="6" class="empty-state">Belum ada tiket.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<div style="margin-top:20px">{{ $tickets->links() }}</div>

<!-- Modal Tambah Tiket (Admin/Guru) -->
@if(!auth()->user()->isSiswa())
<div class="modal-overlay" id="modal-ticket">
  <div class="modal">
    <div class="modal-header"><h3>Buat Tiket Baru</h3><button class="modal-close" onclick="closeModal('modal-ticket')">✕</button></div>
    <form method="POST" action="{{ route('ebk.tickets.store') }}">
      @csrf
        <div class="field-group"><label>Jenis Layanan</label>
          <select name="layanan_id" id="modal_layanan_id" required onchange="toggleSiswaRequired()">
            @foreach($layanans as $l)
            <option value="{{ $l->id }}" data-jenis="{{ $l->jenis }}">{{ $l->nama }} ({{ ucfirst($l->jenis) }})</option>
            @endforeach
          </select>
        </div>
      <div class="form-row">
        <div class="field-group"><label>Guru BK</label>
          <select name="guru_id" required>
            @foreach($guruList as $g)
            <option value="{{ $g->id }}" {{ auth()->id() === $g->id ? 'selected' : '' }}>{{ $g->name }}</option>
            @endforeach
          </select>
        </div>
        <div id="siswa_selection_field" class="field-group"><label>Target Siswa <span id="siswa_required_label" style="color:var(--danger)">*</span></label>
          <select name="siswa_id" id="modal_siswa_id" required>
            <option value="">Pilih siswa...</option>
            @foreach($siswaList as $s)
            <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->nis_nip }})</option>
            @endforeach
          </select>
          <small id="siswa_help_text" style="color:var(--muted);display:none">Kosongkan jika ingin membuat room kelompok kosong (join via link/tambah manual).</small>
        </div>
      </div>
      <div class="field-group"><label>Judul Masalah</label><input type="text" name="judul" required placeholder="Judul singkat masalah..."></div>
      <div class="field-group"><label>Deskripsi Masalah</label><textarea name="deskripsi" required placeholder="Jelaskan masalah..."></textarea></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('modal-ticket')">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Buat Tiket</button>
      </div>
    </form>
  </div>
</div>
@endif

<!-- Modal Selesaikan -->
<div class="modal-overlay" id="modal-selesaikan">
  <div class="modal" style="max-width:420px">
    <div class="modal-header"><h3>Selesaikan Konsultasi</h3><button class="modal-close" onclick="closeModal('modal-selesaikan')">✕</button></div>
    <div class="info-box mb-20"><i class="fas fa-info-circle"></i><span>Setelah diselesaikan, sesi chat akan ditutup. Riwayat percakapan tetap tersimpan.</span></div>
    <form method="POST" id="form-selesaikan">
      @csrf @method('PATCH')
      <input type="hidden" name="status" value="selesai">
      <div class="field-group"><label>Kesimpulan / Catatan Akhir</label><textarea name="kesimpulan_akhir" placeholder="Tulis kesimpulan dari sesi konseling ini..."></textarea></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('modal-selesaikan')">Batal</button>
        <button type="submit" class="btn btn-gold"><i class="fas fa-check-double"></i> Tandai Selesai</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function selesaikan(id) {
  document.getElementById('form-selesaikan').action = '/ebk/tickets/' + id + '/status';
  openModal('modal-selesaikan');
}

function toggleSiswaRequired() {
    const selectLayanan = document.getElementById('modal_layanan_id');
    const selectedOption = selectLayanan.options[selectLayanan.selectedIndex];
    const jenis = selectedOption.getAttribute('data-jenis');
    
    const siswaSelect = document.getElementById('modal_siswa_id');
    const requiredLabel = document.getElementById('siswa_required_label');
    const helpText = document.getElementById('siswa_help_text');
    
    if (jenis === 'kelompok') {
        siswaSelect.required = false;
        requiredLabel.style.display = 'none';
        helpText.style.display = 'block';
    } else {
        siswaSelect.required = true;
        requiredLabel.style.display = 'inline';
        helpText.style.display = 'none';
    }
}

// Initialize on open
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('modal_layanan_id')) {
        toggleSiswaRequired();
    }
});
</script>
@endpush
@endsection
