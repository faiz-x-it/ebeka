@extends('ebk.layout')

@section('page-title', 'Hasil Asesmen')

@section('content')
<div class="page-header">
  <h2>Hasil Asesmen Siswa</h2>
  <p>Lihat skor dan kategori hasil jawaban siswa untuk asesmen yang sudah diisi.</p>
</div>

<div class="card mb-20">
  <div class="filter-bar" style="padding:24px;">
    <form action="{{ route('ebk.asesmen.results') }}" method="GET" style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end;">
      <div style="flex:1;min-width:250px;">
        <label style="display:block;font-size:13px;font-weight:600;margin-bottom:7px;">Filter Asesmen</label>
        <select name="asesmen_id" class="form-control">
          <option value="">Semua Asesmen</option>
          @foreach($asesmens as $asesmen)
            <option value="{{ $asesmen->id }}" {{ request('asesmen_id') == $asesmen->id ? 'selected' : '' }}>{{ $asesmen->title }}</option>
          @endforeach
        </select>
      </div>
      <button type="submit" class="btn btn-primary">Filter</button>
    </form>
  </div>
</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Siswa</th>
          <th>Asesmen</th>
          <th>Skor/Kategori</th>
          <th>Hasil</th>
          <th>Tanggal Isi</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($responses as $response)
          <tr>
            <td><strong>{{ $response->siswa->name }}</strong></td>
            <td>{{ $response->asesmen->title }}</td>
            <td>
              @if($response->asesmen->scoring_type === 'PERCENTAGE')
                <span style="font-weight:700;color:{{ $response->summary_data['skor_persentase'] > 80 ? '#10B981' : ($response->summary_data['skor_persentase'] >= 50 ? '#F59E0B' : '#EF4444') }};">
                  {{ $response->summary_data['skor_persentase'] ?? 0 }}%
                </span>
              @else
                <span style="font-weight:700;">{{ $response->total_skor }} poin</span>
              @endif
            </td>
            <td>
              <span class="badge {{ 
                $response->asesmen->scoring_type === 'PERCENTAGE' 
                  ? ($response->summary_data['skor_persentase'] > 80 ? 'badge-success' : ($response->summary_data['skor_persentase'] >= 50 ? 'badge-warning' : 'badge-danger'))
                  : 'badge-info'
              }}">
                {{ $response->kategori_hasil }}
              </span>
            </td>
            <td>{{ $response->created_at->format('d M Y H:i') }}</td>
            <td>
              <a href="{{ route('ebk.asesmen.response.show', $response) }}" class="btn btn-secondary btn-sm">Lihat Detail</a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="text-muted">Belum ada jawaban asesmen yang diisi siswa.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-20">
    {{ $responses->links() }}
  </div>
</div>
@endsection
