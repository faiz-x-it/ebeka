@extends('ebk.layout')

@section('page-title', 'Pilih Asesmen')

@section('content')
<div class="page-header">
  <h2>Pilih Asesmen Aktif</h2>
  <p>Pilih asesmen yang ingin Anda isi untuk mendapatkan hasil klasifikasi.</p>
</div>

@if($asesmens->isEmpty())
  <div class="card empty-state">
    <i class="fas fa-info-circle"></i>
    <p>Tidak ada asesmen aktif saat ini.</p>
  </div>
@else
  <div class="row">
    @foreach($asesmens as $asesmen)
      <div class="col-md-6 col-xl-4 mb-20">
        <div class="card card-hover">
          <div class="card-body">
            <div class="badge badge-primary mb-12">{{ $asesmen->assessment_type ?? 'Umum' }}</div>
            <h3 class="card-title">{{ $asesmen->title }}</h3>
            <p class="card-text">{{ \Illuminate\Support\Str::limit($asesmen->description ?: 'Tidak ada deskripsi tambahan.', 120) }}</p>
            <p style="font-size:13px;color:var(--muted);margin-top:10px;">
              <strong>{{ $asesmen->soalAsesmen->count() }}</strong> soal ·
              <strong>{{ $asesmen->scoring_type === 'PERCENTAGE' ? 'Persentase' : 'Kategori' }}</strong>
            </p>

            @php $existing = $responses[$asesmen->id] ?? null; @endphp
            @if($existing)
              <div class="info-box" style="margin-top:12px;">
                <i class="fas fa-check-circle"></i>
                Sudah diisi pada {{ $existing->created_at->format('d M Y') }}
              </div>
            @endif

            <div style="margin-top:18px;display:flex;gap:10px;flex-wrap:wrap;">
              <a href="{{ route('ebk.asesmen.fill', $asesmen) }}" class="btn btn-primary btn-sm">{{ $existing ? 'Lihat Hasil' : 'Isi Asesmen' }}</a>
              @if($existing)
                <span class="badge badge-success">Sudah selesai</span>
              @endif
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>
@endif
@endsection