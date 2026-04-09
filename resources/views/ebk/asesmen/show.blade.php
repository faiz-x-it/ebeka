@extends('ebk.layout')

@section('page-title', 'Detail Hasil Asesmen')

@section('content')
<div class="page-header">
  <h2>Detail Hasil Asesmen</h2>
  <p>Lihat jawaban lengkap siswa beserta scoring.</p>
</div>

<div class="card mb-20">
  <div class="card-header">
    <div>
      <h3 class="card-title">{{ $response->asesmen->title }}</h3>
      <p class="card-subtitle">Siswa: <strong>{{ $response->siswa->name }}</strong></p>
    </div>
    <div>
      <p style="font-size:12px;color:var(--muted);margin-bottom:8px;">{{ $response->created_at->format('d M Y H:i') }}</p>
      <span class="badge {{ 
        $response->asesmen->scoring_type === 'PERCENTAGE' 
          ? ($response->summary_data['skor_persentase'] > 80 ? 'badge-success' : ($response->summary_data['skor_persentase'] >= 50 ? 'badge-warning' : 'badge-danger'))
          : 'badge-info'
      }}">
        {{ $response->kategori_hasil }}
      </span>
    </div>
  </div>

  <!-- Score Summary -->
  @if($response->asesmen->scoring_type === 'PERCENTAGE')
    <div style="padding:24px;">
      <h4 style="font-size:14px;font-weight:700;margin-bottom:16px;">📊 Ringkasan Skor</h4>
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:24px;">
        <div style="padding:16px;background:var(--surface2);border-radius:8px;border-left:4px solid{{ $response->summary_data['skor_persentase'] > 80 ? '#10B981' : ($response->summary_data['skor_persentase'] >= 50 ? '#F59E0B' : '#EF4444') }};">
          <p style="font-size:12px;color:var(--muted);margin:0 0 4px;">Skor Persentase</p>
          <p style="font-size:24px;font-weight:700;color:var(--charcoal);margin:0;">{{ $response->summary_data['skor_persentase'] ?? 0 }}%</p>
        </div>
        <div style="padding:16px;background:var(--surface2);border-radius:8px;border-left:4px solid var(--teal);">
          <p style="font-size:12px;color:var(--muted);margin:0 0 4px;">Skor Aktual</p>
          <p style="font-size:24px;font-weight:700;color:var(--charcoal);margin:0;">{{ $response->summary_data['skor_aktual'] ?? 0 }} / {{ $response->summary_data['skor_maksimal'] ?? 0 }}</p>
        </div>
        <div style="padding:16px;background:var(--surface2);border-radius:8px;border-left:4px solid var(--slate);">
          <p style="font-size:12px;color:var(--muted);margin:0 0 4px;">Kategori</p>
          <p style="font-size:24px;font-weight:700;color:var(--charcoal);margin:0;">{{ $response->kategori_hasil }}</p>
        </div>
      </div>
    </div>
  @else
    <div style="padding:24px;">
      <h4 style="font-size:14px;font-weight:700;margin-bottom:16px;">📊 Ringkasan Kategori</h4>
      <div style="padding:16px;background:var(--surface2);border-radius:8px;border-left:4px solid var(--teal);margin-bottom:24px;">
        <p style="font-size:12px;color:var(--muted);margin:0 0 4px;">Kategori Tertinggi</p>
        <p style="font-size:24px;font-weight:700;color:var(--charcoal);margin:0;">{{ $response->kategori_hasil }}</p>
      </div>

      @if($response->summary_data && isset($response->summary_data['category_breakdown']))
        <h4 style="font-size:14px;font-weight:700;margin-bottom:12px;">Breakdown Skor per Kategori</h4>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px;">
          @foreach($response->summary_data['category_breakdown'] as $kategori => $skor)
            <div style="padding:12px;background:var(--surface2);border-radius:8px;text-align:center;">
              <p style="font-size:12px;color:var(--muted);margin:0 0 4px;">{{ $kategori }}</p>
              <p style="font-size:20px;font-weight:700;color:var(--charcoal);margin:0;">{{ $skor }}</p>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  @endif
</div>

<!-- Jawaban Detail -->
<div class="card">
  <div style="padding:24px;border-bottom:1px solid var(--cream-dark);">
    <h4 style="font-size:14px;font-weight:700;margin:0;">📝 Detail Jawaban</h4>
  </div>

  @if($soalAsesmen && $soalAsesmen->count() > 0)
    <div style="padding:24px;">
@foreach($soalAsesmen as $soal)
                <div style="margin-bottom:24px;padding:16px;background:var(--surface2);border-radius:8px;">
                  <p style="font-size:13px;font-weight:700;color:var(--charcoal);margin:0 0 8px;">
                    <strong>{{ $soal->nomor_soal }}. {{ $soal->soal_text }}</strong>
                  </p>

                  @php
                    $jawabSiswa = strtolower($response->jawaban[$soal->id] ?? '');
                    $skor = $soal->getSkor($jawabSiswa);
                  @endphp

                  <div style="padding:12px;background:#fff;border-radius:6px;margin-bottom:8px;">
                    <p style="font-size:12px;color:var(--muted);margin:0 0 4px;">Jawaban Siswa:</p>
                    <p style="font-size:13px;font-weight:700;color:var(--teal);margin:0;">
                      {{ strtoupper($jawabSiswa) }}.
                      @if($jawabSiswa === 'a' && $soal->pil_a)
                        {{ $soal->pil_a }}
                      @elseif($jawabSiswa === 'b' && $soal->pil_b)
                        {{ $soal->pil_b }}
                      @elseif($jawabSiswa === 'c' && $soal->pil_c)
                        {{ $soal->pil_c }}
                      @elseif($jawabSiswa === 'd' && $soal->pil_d)
                        {{ $soal->pil_d }}
                      @elseif($jawabSiswa === 'e' && $soal->pil_e)
                        {{ $soal->pil_e }}
              @endif
            </p>
          </div>

          @if($response->asesmen->scoring_type === 'PERCENTAGE')
            <div style="display:flex;gap:12px;font-size:12px;">
              <div>
                <p style="color:var(--muted);margin:0 0 2px;">Skor Diperoleh</p>
                <p style="font-weight:700;color:var(--charcoal);margin:0;">{{ $skor }}</p>
              </div>
              <div>
                <p style="color:var(--muted);margin:0 0 2px;">Skor Maksimal</p>
                <p style="font-weight:700;color:var(--charcoal);margin:0;">{{ max($soal->skor_a, $soal->skor_b, $soal->skor_c, $soal->skor_d, $soal->skor_e) }}</p>
              </div>
              @if($soal->kategori_label)
                <div>
                  <p style="color:var(--muted);margin:0 0 2px;">Label</p>
                  <p style="font-weight:700;color:var(--charcoal);margin:0;">{{ $soal->kategori_label }}</p>
                </div>
              @endif
            </div>
          @else
            @if($soal->kategori_label)
              <div style="font-size:12px;">
                <p style="color:var(--muted);margin:0 0 2px;">Kategori</p>
                <p style="font-weight:700;color:var(--charcoal);margin:0;">{{ $soal->kategori_label }} (+{{ $skor }})</p>
              </div>
            @endif
          @endif
        </div>
      @endforeach
    </div>
  @else
    <div class="info-box" style="margin:0;background:rgba(192,57,43,0.08);border-left-color:#c0392b;color:#c0392b;">
      <i class="fas fa-exclamation-circle"></i>
      Tidak ada soal untuk ditampilkan.
    </div>
  @endif
</div>

<div style="margin-top:20px;">
  <a href="{{ route('ebk.asesmen.results') }}" class="btn btn-secondary">Kembali ke Hasil</a>
</div>
@endsection
