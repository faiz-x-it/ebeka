@extends('ebk.layout')
@section('title', 'Rekap Laporan')
@section('page-title', 'Rekap Laporan')

@section('content')
<div class="page-header">
  <h2>Rekap Laporan</h2>
  <p>Statistik dan laporan konseling komprehensif</p>
</div>

<div class="rekap-nav">
  <div class="rekap-tab active" onclick="switchRekap(this,'rekap-siswa')">Per Siswa</div>
  <div class="rekap-tab" onclick="switchRekap(this,'rekap-kelas')">Per Kelas</div>
  <div class="rekap-tab" onclick="switchRekap(this,'rekap-bulan')">Per Bulan</div>
</div>

<!-- Per Siswa -->
<div id="rekap-siswa">
  <div class="card">
    <div class="card-header">
      <div class="card-title">Rekap Per Siswa</div>
      <button class="btn btn-secondary btn-sm" onclick="window.print()"><i class="fas fa-print"></i> Cetak</button>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Nama Siswa</th><th>Kelas</th><th>Total Kasus</th><th>Selesai</th><th>Status</th></tr></thead>
        <tbody>
          @forelse($rekapSiswa as $r)
          <tr>
            <td><b>{{ $r->name }}</b></td>
            <td>{{ $r->dataKelas?->name ?? '—' }}</td>
            <td><span class="badge badge-info">{{ $r->total_kasus }}</span></td>
            <td><span class="badge badge-success">{{ $r->selesai }}</span></td>
            <td>
              @if($r->total_kasus > $r->selesai)
                <span class="badge badge-warning">Aktif</span>
              @else
                <span class="badge badge-success">Selesai</span>
              @endif
            </td>
          </tr>
          @empty
          <tr><td colspan="5" class="empty-state" style="padding:24px">Belum ada data.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Per Kelas -->
<div id="rekap-kelas" style="display:none">
  <div class="card">
    <div class="card-header"><div class="card-title">Rekap Per Kelas</div></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Kelas</th><th>Total Siswa</th><th>Pernah Konsultasi</th><th>Total Kasus</th><th>%</th></tr></thead>
        <tbody>
          @forelse($rekapKelas as $r)
          <tr>
            <td><b>{{ $r->name }}</b></td>
            <td>{{ $r->total_siswa }}</td>
            <td>{{ $r->pernah_konsultasi }}</td>
            <td>{{ $r->total_kasus }}</td>
            <td><span class="badge badge-info">{{ $r->persen }}%</span></td>
          </tr>
          @empty
          <tr><td colspan="5" class="empty-state" style="padding:24px">Belum ada data.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Per Bulan -->
<div id="rekap-bulan" style="display:none">
  <div class="card">
    <div class="card-header"><div class="card-title">Rekap Per Bulan</div></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Bulan</th><th>Tiket Masuk</th><th>Diselesaikan</th><th>Rate</th></tr></thead>
        <tbody>
          @php
          $bulanNames = ['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'];
          @endphp
          @forelse($rekapBulan as $r)
          <tr>
            <td><b>{{ $bulanNames[$r->bulan] ?? $r->bulan }} {{ $r->tahun }}</b></td>
            <td>{{ $r->total_masuk }}</td>
            <td>{{ $r->diselesaikan }}</td>
            <td><span class="badge badge-{{ $r->total_masuk > 0 && $r->diselesaikan >= $r->total_masuk ? 'success' : 'warning' }}">
              {{ $r->total_masuk > 0 ? round($r->diselesaikan/$r->total_masuk*100) : 0 }}%
            </span></td>
          </tr>
          @empty
          <tr><td colspan="4" class="empty-state" style="padding:24px">Belum ada data.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@push('scripts')
<script>
function switchRekap(tab, id) {
  document.querySelectorAll('.rekap-tab').forEach(t => t.classList.remove('active'));
  tab.classList.add('active');
  ['rekap-siswa','rekap-kelas','rekap-bulan'].forEach(r => {
    document.getElementById(r).style.display = r === id ? 'block' : 'none';
  });
}
</script>
@endpush
@endsection
