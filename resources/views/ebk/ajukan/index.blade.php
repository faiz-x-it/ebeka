@extends('ebk.layout')
@section('title', 'Ajukan Konsultasi')
@section('page-title', 'Ajukan Konsultasi')

@section('content')
<div class="page-header">
  <h2>Ajukan Konsultasi Baru</h2>
  <p>Ceritakan masalahmu kepada Guru BK terpercaya</p>
</div>

<div class="warning-box mb-20"><i class="fas fa-shield-alt"></i><span>Konsultasi ini bersifat <b>sepenuhnya rahasia</b>. Guru BK berkomitmen menjaga privasi kamu.</span></div>

<!-- Step Indicator -->
<div style="display:flex;gap:0;margin-bottom:28px;background:#fff;border-radius:var(--radius);padding:20px;box-shadow:var(--shadow)">
  @foreach(['2'=>'Jenis Layanan','3'=>'Detail','4'=>'Submit'] as $n=>$label)
  <div style="flex:1;text-align:center;position:relative">
    <div id="step-dot-{{ $n }}" style="width:36px;height:36px;border-radius:50%;background:{{ $n=='2'?'var(--teal)':'var(--cream-dark)' }};color:{{ $n=='2'?'#fff':'var(--muted)' }};display:flex;align-items:center;justify-content:center;font-weight:700;margin:0 auto 6px;font-size:14px;transition:all .3s">{{ $n-1 }}</div>
    <p id="step-lbl-{{ $n }}" style="font-size:12px;font-weight:600;color:{{ $n=='2'?'var(--teal)':'var(--muted)' }};transition:color .3s">{{ $label }}</p>
  </div>
  @if($n < 4)<div style="flex:1;display:flex;align-items:center;padding-bottom:22px"><div style="height:2px;background:var(--cream-dark);width:100%"></div></div>@endif
  @endforeach
</div>

<form method="POST" action="{{ route('ebk.tickets.store') }}" id="form-ajukan">
  @csrf
  <input type="hidden" name="siswa_id" value="{{ auth()->id() }}">
  <input type="hidden" name="guru_id" value="{{ $myGuru->id ?? '' }}">
  <input type="hidden" id="selected-layanan-id" name="layanan_id" value="">

  <!-- Step 1: Info Guru BK (Automatic) -->
  <div id="step-1" style="display:none"></div>
  
  <div class="card mb-20">
    <div style="display:flex;align-items:center;gap:16px">
      <div style="width:50px;height:50px;border-radius:50%;background:var(--teal);display:flex;align-items:center;justify-content:center;color:#fff;font-size:20px;font-weight:700">
        {{ $myGuru ? $myGuru->initials() : '?' }}
      </div>
      <div>
        <p style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:700;letter-spacing:.5px">Guru BK Pengampu</p>
        <h4 style="font-size:16px;color:var(--charcoal)">{{ $myGuru->name ?? 'Belum ada guru pengampu' }}</h4>
        @if(!$myGuru)
          <p style="font-size:12px;color:var(--danger)">Silakan hubungi admin untuk pengaturan kelas.</p>
        @endif
      </div>
    </div>
  </div>

  <!-- Step 2: Pilih Layanan -->
  <div id="step-2">
    <div class="card">
      <div class="card-header"><div class="card-title">Pilih Jenis Layanan Konseling</div></div>
      <div class="grid-3" style="margin-bottom:20px">
        @foreach($layanans as $l)
        <div id="layanan-opt-{{ $l->id }}" onclick="selectLayanan({{ $l->id }}, {{ $l->allow_anonymous ? 1 : 0 }}, '{{ $l->jenis }}')"
             style="border:2px solid var(--cream-dark);border-radius:var(--radius);padding:16px;cursor:pointer;text-align:center;transition:all .2s">
          <i class="fas {{ $l->icon }}" style="font-size:28px;color:{{ $l->warna }};margin-bottom:8px;display:block"></i>
          <p style="font-weight:700;font-size:14px">{{ $l->nama }}</p>
          <p class="text-muted" style="font-size:12px;margin-top:4px">{{ Str::limit($l->deskripsi, 50) }}</p>
          @if($l->jenis === 'kelompok')
            <span class="badge badge-info" style="margin-top:8px">Kelompok (Max {{ $l->max_anggota }})</span>
          @endif
        </div>
        @endforeach
      </div>
      <div style="display:flex;gap:10px;justify-content:flex-end">
        <button type="button" class="btn btn-primary" onclick="goStep(3)">Selanjutnya <i class="fas fa-arrow-right"></i></button>
      </div>
    </div>
  </div>

  <!-- Step 3: Detail Konsultasi -->
  <div id="step-3" style="display:none">
    <div class="card">
      <div class="card-header"><div class="card-title">Detail Konsultasi</div></div>
      <div class="field-group"><label>Judul / Topik Masalah</label><input type="text" name="judul" required placeholder="Contoh: Masalah kepercayaan diri saat presentasi"></div>
      
      <div id="anon-option-wrap" style="display:none;margin-bottom:15px;padding:12px;background:rgba(13,124,102,0.05);border-radius:8px">
        <label style="display:flex;align-items:center;gap:10px;cursor:pointer">
            <input type="checkbox" name="is_anonymous" value="1" style="width:20px;height:20px">
            <div>
                <span style="font-weight:700;font-size:14px;color:var(--teal)">Kirim secara Anonim (Rahasia)</span>
                <p style="font-size:11px;color:var(--muted);margin-top:2px">Pesan yang kamu kirim tidak akan tersimpan di riwayatmu, tapi tetap terbaca oleh Guru BK.</p>
            </div>
        </label>
      </div>

      <div class="field-group"><label>Ceritakan masalahmu secara detail <span style="color:var(--teal)">(Rahasia)</span></label><textarea name="deskripsi" required style="min-height:150px" placeholder="Ceritakan apa yang sedang kamu alami, rasakan, dan apa yang membuatmu memutuskan untuk berkonsultasi..."></textarea></div>
      <div class="field-group"><label>Tindakan yang sudah kamu lakukan <span style="color:var(--muted);font-weight:400">(opsional)</span></label><textarea name="tindakan_siswa" placeholder="Apakah kamu sudah mencoba melakukan sesuatu untuk mengatasi masalah ini?"></textarea></div>
      <div style="display:flex;gap:10px;justify-content:space-between">
        <button type="button" class="btn btn-secondary" onclick="goStep(2)"><i class="fas fa-arrow-left"></i> Kembali</button>
        <button type="button" class="btn btn-primary" onclick="goStep(4)">Review & Submit <i class="fas fa-arrow-right"></i></button>
      </div>
    </div>
  </div>

  <!-- Step 4: Konfirmasi -->
  <div id="step-4" style="display:none">
    <div class="card">
      <div class="card-header"><div class="card-title">Review & Konfirmasi</div></div>
      <div style="background:var(--cream);border-radius:var(--radius-sm);padding:20px;margin-bottom:20px">
        <div class="profile-info-grid">
          <div class="profile-info-item"><label>Jenis Layanan</label><p id="review-layanan">—</p></div>
          <div class="profile-info-item"><label>Judul / Topik</label><p id="review-judul">—</p></div>
        </div>
        <div style="margin-top: 15px;">
          <label style="font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase;">Masalah</label>
          <p id="review-deskripsi" style="font-size: 14px; margin-top: 5px; color: var(--charcoal); white-space: pre-wrap;"></p>
        </div>
        <div id="review-tindakan-wrap" style="margin-top: 15px; display: none;">
          <label style="font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase;">Tindakan yang Sudah Dilakukan</label>
          <p id="review-tindakan" style="font-size: 14px; margin-top: 5px; color: var(--charcoal); white-space: pre-wrap;"></p>
        </div>
      </div>
      <div class="info-box mb-20"><i class="fas fa-lock"></i><span>Konsultasi ini akan dirahasiakan. Hanya kamu dan Guru BK yang dapat mengaksesnya.</span></div>
      <div style="display:flex;gap:10px;justify-content:space-between">
        <button type="button" class="btn btn-secondary" onclick="goStep(3)"><i class="fas fa-arrow-left"></i> Kembali</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Kirim Konsultasi</button>
      </div>
    </div>
  </div>
</form>

@push('scripts')
<script>
let selectedLayananId = null;
let selectedLayananName = '';
let allowAnon = false;
let jenisLayanan = 'pribadi';

function selectLayanan(id, anon, jenis) {
  selectedLayananId = id;
  allowAnon = anon == 1;
  jenisLayanan = jenis;

  document.querySelectorAll('[id^="layanan-opt-"]').forEach(el => {
    el.style.border = '2px solid var(--cream-dark)';
    el.style.background = '';
  });
  
  const el = document.getElementById('layanan-opt-' + id);
  el.style.border = '2px solid var(--teal)';
  el.style.background = 'rgba(13,124,102,0.04)';
  selectedLayananName = el.querySelector('p').textContent;
  document.getElementById('selected-layanan-id').value = id;
  
  // Show/hide anonymous option
  document.getElementById('anon-option-wrap').style.display = allowAnon ? 'block' : 'none';
}

function goStep(n) {
  if(n === 3 && !selectedLayananId) { alert('Pilih jenis layanan terlebih dahulu!'); return; }
  if(n === 4) {
    document.getElementById('review-layanan').textContent = selectedLayananName || '—';
    document.getElementById('review-judul').textContent = document.getElementsByName('judul')[0].value || '—';
    document.getElementById('review-deskripsi').textContent = document.getElementsByName('deskripsi')[0].value || '—';
    const tindakan = document.getElementsByName('tindakan_siswa')[0].value;
    if(tindakan) {
      document.getElementById('review-tindakan').textContent = tindakan;
      document.getElementById('review-tindakan-wrap').style.display = 'block';
    } else {
      document.getElementById('review-tindakan-wrap').style.display = 'none';
    }
  }
  for(let i=2;i<=4;i++) {
    const el = document.getElementById('step-' + i);
    if(el) el.style.display = i===n ? 'block' : 'none';
    const dot = document.getElementById('step-dot-' + i);
    const lbl = document.getElementById('step-lbl-' + i);
    if(dot) { dot.style.background = i<=n ? 'var(--teal)' : 'var(--cream-dark)'; dot.style.color = i<=n ? '#fff' : 'var(--muted)'; }
    if(lbl) { lbl.style.color = i<=n ? 'var(--teal)' : 'var(--muted)'; }
  }
}
</script>
@endpush
@endsection
