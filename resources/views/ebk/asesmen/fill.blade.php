@extends('ebk.layout')

@section('page-title', $asesmen->title)

@section('content')
<div class="page-header">
  <h2>{{ $asesmen->title }}</h2>
  <p>{{ $asesmen->description ?: 'Isi asesmen berikut untuk mendapatkan hasil klasifikasi.' }}</p>
</div>

<div class="card mb-20">
  <div class="card-header">
    <div>
      <p style="font-size:13px;color:var(--muted);margin-top:2px;">
        Kategori: <strong>{{ $asesmen->assessment_type ?? '-' }}</strong> ·
        Tipe Scoring: <strong>{{ $asesmen->scoring_type === 'PERCENTAGE' ? 'Persentase' : 'Kategori' }}</strong>
      </p>
    </div>
  </div>
</div>

@if(isset($existing) && $existing)
  <div class="card mb-20">
    <div class="card-header">
      <h3 class="card-title">Hasil Asesmen Anda</h3>
    </div>
    <div class="card-body">
      @if($asesmen->scoring_type === 'PERCENTAGE')
        <div style="margin-bottom:16px;">
          <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
            <div style="flex:1;min-width:220px;">
              <div class="progress-bar">
                <div class="progress-fill" style="width:{{ $existing->summary_data['skor_persentase'] ?? 0 }}%;background:{{ $existing->summary_data['skor_persentase'] > 80 ? '#10B981' : ($existing->summary_data['skor_persentase'] >= 50 ? '#F59E0B' : '#EF4444') }};"></div>
              </div>
            </div>
            <div style="min-width:140px;text-align:right;">
              <p style="font-size:20px;font-weight:700;margin:0;">{{ $existing->summary_data['skor_persentase'] ?? 0 }}%</p>
              <p style="font-size:14px;color:var(--muted);margin:0;">{{ $existing->kategori_hasil }}</p>
            </div>
          </div>
        </div>
      @else
        <div style="margin-bottom:16px;">
          <p style="font-size:16px;font-weight:700;margin:0;">Kategori Hasil: {{ $existing->kategori_hasil }}</p>
          <p style="font-size:14px;color:var(--muted);margin:0;">Total skor: {{ $existing->total_skor }}</p>
        </div>

        @if($existing->summary_data && isset($existing->summary_data['category_breakdown']))
          <div style="padding:16px;background:var(--surface2);border-radius:10px;margin-top:12px;">
            @foreach($existing->summary_data['category_breakdown'] as $kategori => $skor)
              <div style="display:flex;justify-content:space-between;margin-bottom:10px;">
                <span>{{ $kategori }}</span>
                <strong>{{ $skor }} poin</strong>
              </div>
            @endforeach
          </div>
        @endif
      @endif

      <div style="margin-top:24px;">
        <h4 style="font-size:14px;font-weight:700;margin-bottom:12px;">Jawaban Anda</h4>
        @foreach($asesmen->soalAsesmen as $soal)
          <div style="margin-bottom:14px;padding:14px;background:var(--surface2);border-radius:10px;">
            <p style="margin:0 0 8px;font-weight:700;">{{ $soal->nomor_soal }}. {{ $soal->soal_text }}</p>
            <p style="margin:0;color:var(--teal);font-weight:600;">Jawaban: {{ strtoupper($existing->jawaban[$soal->id] ?? '-') }}</p>
          </div>
        @endforeach
      </div>

      <div style="margin-top:20px;display:flex;gap:10px;flex-wrap:wrap;">
        <a href="{{ route('ebk.asesmen.show-active') }}" class="btn btn-secondary">Kembali ke Daftar</a>
      </div>
    </div>
  </div>
@else
  @if($asesmen->soalAsesmen->isNotEmpty())
    <form action="{{ route('ebk.asesmen.submit-response', $asesmen) }}" method="POST">
      @csrf
      <div class="card">
        <div class="card-body">
          @foreach($asesmen->soalAsesmen as $soal)
            <div style="margin-bottom:24px;padding:18px;background:var(--surface2);border-radius:10px;">
              <p style="font-size:14px;font-weight:700;margin-bottom:14px;color:var(--charcoal);">{{ $soal->nomor_soal }}. {{ $soal->soal_text }}</p>
              <div style="display:grid;gap:12px;">
                @foreach(['a','b','c','d','e'] as $option)
                  @php $pil = $soal->{'pil_'. $option}; @endphp
                  @if($pil)
                    <label style="display:flex;align-items:flex-start;gap:12px;cursor:pointer;padding:12px;border-radius:10px;border:1px solid transparent;transition:background .15s;">
                      <input type="radio" name="jawaban[{{ $soal->id }}]" value="{{ $option }}" style="margin-top:4px;" required>
                      <span style="font-size:13px;">{{ strtoupper($option) }}. {{ $pil }}</span>
                    </label>
                  @endif
                @endforeach
              </div>
              @error("jawaban.{$soal->id}")
                <span style="color:#c0392b;font-size:12px;display:block;margin-top:8px;">{{ $message }}</span>
              @enderror
            </div>
          @endforeach

          <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:flex-end;">
            <a href="{{ route('ebk.asesmen.show-active') }}" class="btn btn-secondary">Batalkan</a>
            <button type="submit" class="btn btn-primary">Kirim Jawaban</button>
          </div>
        </div>
      </div>
    </form>
  @else
    <div class="card empty-state">
      <i class="fas fa-exclamation-circle"></i>
      <p>Asesmen belum memiliki soal. Silakan hubungi administrator.</p>
      <a href="{{ route('ebk.asesmen.show-active') }}" class="btn btn-secondary" style="margin-top:12px;">Kembali</a>
    </div>
  @endif
@endif
@endsection
