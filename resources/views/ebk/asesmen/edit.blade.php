@extends('ebk.layout')

@section('page-title', 'Edit Asesmen')

@section('content')
<div class="page-header">
  <h2>Edit Asesmen</h2>
  <p>Perbarui judul, deskripsi, tipe scoring, dan kelola butir soal asesmen.</p>
</div>

<div class="row" style="gap:24px;">
  <div class="col-xl-6">
    <div class="card mb-20">
      <div class="card-header">
        <div>
          <h3 class="card-title">Detail Asesmen</h3>
          <p class="card-subtitle">Perbarui informasi asesmen umum.</p>
        </div>
      </div>

      <div class="card-body">
        <form action="{{ route('ebk.asesmen.update', $asesmen) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="field-group">
            <label for="title">Judul Asesmen</label>
            <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $asesmen->title) }}" required>
          </div>

          <div class="field-group">
            <label for="assessment_type">Kategori Asesmen</label>
            <input type="text" id="assessment_type" name="assessment_type" class="form-control" value="{{ old('assessment_type', $asesmen->assessment_type) }}" placeholder="Contoh: Gaya Belajar, Kognitif, Sosial-Emosional" required>
          </div>

          <div class="field-group">
            <label for="scoring_type">Tipe Scoring</label>
            <select id="scoring_type" name="scoring_type" class="form-control" required>
              <option value="PERCENTAGE" {{ old('scoring_type', $asesmen->scoring_type) === 'PERCENTAGE' ? 'selected' : '' }}>Persentase</option>
              <option value="CATEGORY" {{ old('scoring_type', $asesmen->scoring_type) === 'CATEGORY' ? 'selected' : '' }}>Kategori</option>
            </select>
          </div>

          <div class="field-group">
            <label for="description">Deskripsi (opsional)</label>
            <textarea id="description" name="description" class="form-control">{{ old('description', $asesmen->description) }}</textarea>
          </div>

          <div class="field-group">
            <label>
              <input type="checkbox" name="is_active" {{ old('is_active', $asesmen->is_active) ? 'checked' : '' }}>
              Aktifkan asesmen ini
            </label>
          </div>

          <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:flex-end;margin-top:18px;">
            <a href="{{ route('ebk.asesmen.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Perbarui Asesmen</button>
          </div>
        </form>
      </div>
    </div>

    <div class="card mb-20">
      <div class="card-header">
        <div>
          <h3 class="card-title">Tambah Soal Baru</h3>
          <p class="card-subtitle">Tambah butir soal untuk asesmen ini.</p>
        </div>
      </div>

      <div class="card-body">
        <button type="button" class="btn btn-primary btn-sm" onclick="toggleNewQuestionForm()">Tambah Soal Baru</button>

        <div id="new-question-form" style="display:none; margin-top:18px;">
          <form action="{{ route('ebk.asesmen.store-soal', $asesmen) }}" method="POST">
            @csrf

            <div class="field-group">
              <label for="nomor_soal">Nomor Soal</label>
              <input type="number" id="nomor_soal" name="nomor_soal" class="form-control" value="{{ old('nomor_soal') }}" min="1" required>
            </div>

            <div class="field-group">
              <label for="soal_text">Teks Soal</label>
              <textarea id="soal_text" name="soal_text" class="form-control" required>{{ old('soal_text') }}</textarea>
            </div>

            <div class="field-group">
              <label>Pilihan & Skor</label>
              <div style="display:grid;gap:10px;">
                @foreach(['a','b','c','d','e'] as $option)
                  <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;align-items:center;">
                    <div>
                      <label>Pilihan {{ strtoupper($option) }}</label>
                      <input type="text" name="pil_{{ $option }}" class="form-control" placeholder="Pilihan {{ strtoupper($option) }}" value="{{ old('pil_'.$option) }}">
                    </div>
                    <div>
                      <label>Skor {{ strtoupper($option) }}</label>
                      <input type="number" name="skor_{{ $option }}" class="form-control" placeholder="Skor" value="{{ old('skor_'.$option) }}" min="0">
                    </div>
                    <div>
                      <label>Kategori {{ strtoupper($option) }}</label>
                      <input type="text" name="kategori_{{ $option }}" class="form-control" placeholder="Kategori {{ strtoupper($option) }}" value="{{ old('kategori_'.$option) }}">
                    </div>
                  </div>
                @endforeach
              </div>
            </div>

            <div class="field-group">
              <label for="kategori_label">Label Kategori (opsional)</label>
              <input type="text" id="kategori_label" name="kategori_label" class="form-control" value="{{ old('kategori_label') }}">
            </div>

            <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:flex-end;margin-top:18px;">
              <button type="button" class="btn btn-secondary btn-sm" onclick="toggleNewQuestionForm()">Batal</button>
              <button type="submit" class="btn btn-primary btn-sm">Simpan Soal</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-6">
    <div class="card mb-20">
      <div class="card-header">
        <div>
          <h3 class="card-title">Daftar Soal</h3>
          <p class="card-subtitle">Kelola butir soal yang sudah tersedia untuk asesmen ini.</p>
        </div>
      </div>

      <div class="card-body">
        @if($soalAsesmen->isEmpty())
          <div class="empty-state">
            <i class="fas fa-info-circle"></i>
            <p>Belum ada soal untuk asesmen ini. Tambahkan soal baru terlebih dahulu.</p>
          </div>
        @else
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>No</th>
                  <th>Soal</th>
                  <th>Pil A</th>
                  <th>Pil B</th>
                  <th>Pil C</th>
                  <th>Pil D</th>
                  <th>Pil E</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @foreach($soalAsesmen as $soal)
                  <tr>
                    <td>{{ $soal->nomor_soal }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($soal->soal_text, 40) }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($soal->pil_a, 25) }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($soal->pil_b, 25) }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($soal->pil_c, 25) }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($soal->pil_d, 25) }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($soal->pil_e, 25) }}</td>
                    <td style="white-space:nowrap;">
                      <button type="button" class="btn btn-secondary btn-sm" onclick="toggleEditRow({{ $soal->id }})">Edit</button>
                      <form action="{{ route('ebk.asesmen.destroy-soal', [$asesmen, $soal]) }}" method="POST" style="display:inline-block; margin-left:6px;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus soal ini?')">Hapus</button>
                      </form>
                    </td>
                  </tr>

                  <tr id="edit-row-{{ $soal->id }}" class="edit-row" style="display:none; background:rgba(14,68,144,0.05);">
                    <td colspan="8">
                      <form action="{{ route('ebk.asesmen.update-soal', [$asesmen, $soal]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div style="display:grid;gap:10px;">
                          <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
                            <div style="flex:1;min-width:160px;">
                              <label>Nomor Soal</label>
                              <input type="number" name="nomor_soal" class="form-control" value="{{ old('nomor_soal', $soal->nomor_soal) }}" min="1" required>
                            </div>
                            <div style="flex:3;min-width:260px;">
                              <label>Soal</label>
                              <textarea name="soal_text" class="form-control" required>{{ old('soal_text', $soal->soal_text) }}</textarea>
                            </div>
                          </div>

                          @foreach(['a','b','c','d','e'] as $option)
                            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;align-items:center;">
                              <div>
                                <label>Pilihan {{ strtoupper($option) }}</label>
                                <input type="text" name="pil_{{ $option }}" class="form-control" value="{{ old('pil_'.$option, $soal->{'pil_'.$option}) }}">
                              </div>
                              <div>
                                <label>Skor {{ strtoupper($option) }}</label>
                                <input type="number" name="skor_{{ $option }}" class="form-control" value="{{ old('skor_'.$option, $soal->{'skor_'.$option}) }}" min="0">
                              </div>
                              <div>
                                <label>Kategori {{ strtoupper($option) }}</label>
                                <input type="text" name="kategori_{{ $option }}" class="form-control" value="{{ old('kategori_'.$option, $soal->{'kategori_'.$option}) }}">
                              </div>
                            </div>
                          @endforeach

                          <div class="field-group">
                            <label>Label Kategori (opsional)</label>
                            <input type="text" name="kategori_label" class="form-control" value="{{ old('kategori_label', $soal->kategori_label) }}">
                          </div>

                          <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:flex-end;">
                            <button type="button" class="btn btn-secondary btn-sm" onclick="toggleEditRow({{ $soal->id }})">Batal</button>
                            <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                          </div>
                        </div>
                      </form>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function toggleNewQuestionForm() {
  const form = document.getElementById('new-question-form');
  form.style.display = form.style.display === 'none' ? 'block' : 'none';
}

function toggleEditRow(id) {
  const row = document.getElementById('edit-row-' + id);
  if (!row) return;
  row.style.display = row.style.display === 'none' ? 'table-row' : 'none';
}
</script>
@endpush
