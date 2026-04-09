@extends('ebk.layout')

@section('page-title', 'Tambah Asesmen')

@section('content')
<div class="page-header">
  <h2>Tambah Asesmen Baru</h2>
  <p>Definisikan judul, deskripsi, tipe scoring, dan pertanyaan asesmen untuk siswa.</p>
</div>

<div class="card">
  <form action="{{ route('ebk.asesmen.store') }}" method="POST">
    @csrf
    <div class="form-row">
      <div class="field-group">
        <label for="title">Judul Asesmen</label>
        <input type="text" id="title" name="title" class="form-control" value="{{ old('title') }}" required>
      </div>
      <div class="field-group">
        <label for="assessment_type">Kategori Asesmen</label>
        <input type="text" id="assessment_type" name="assessment_type" class="form-control" value="{{ old('assessment_type') }}" placeholder="Contoh: Gaya Belajar, Kognitif, Sosial-Emosional" required>
      </div>
      <div class="field-group">
        <label for="scoring_type">Tipe Scoring</label>
        <select id="scoring_type" name="scoring_type" class="form-control" required>
          <option value="">-- Pilih Tipe Scoring --</option>
          <option value="PERCENTAGE" {{ old('scoring_type') === 'PERCENTAGE' ? 'selected' : '' }}>Persentase (Kognitif, Akademik, Moral)</option>
          <option value="CATEGORY" {{ old('scoring_type') === 'CATEGORY' ? 'selected' : '' }}>Kategori (Gaya Belajar, Karir, Individu)</option>
        </select>
        @error('scoring_type') <span style="color:#c0392b;font-size:12px;">{{ $message }}</span> @enderror
      </div>
    </div>

    <div class="field-group">
      <label for="description">Deskripsi (opsional)</label>
      <textarea id="description" name="description" class="form-control">{{ old('description') }}</textarea>
    </div>

    <div class="field-group">
      <label>Pertanyaan Asesmen (Legacy)</label>
      <div id="question-list">
        @php $oldQuestions = old('questions', ['']); @endphp
        @foreach($oldQuestions as $index => $question)
          <div class="field-group" style="margin-bottom:10px; display:flex; gap:10px; align-items:flex-start;">
            <input type="text" name="questions[]" class="form-control" value="{{ $question }}" placeholder="Pertanyaan {{ $index + 1 }}" required>
            @if($index > 0)
              <button type="button" class="btn btn-secondary btn-sm" onclick="removeQuestion(this)">Hapus</button>
            @endif
          </div>
        @endforeach
      </div>
      <button type="button" class="btn btn-primary btn-sm" onclick="addQuestion()">Tambah Pertanyaan</button>
      <p style="font-size:12px;color:var(--muted);margin-top:8px;">💡 Anda bisa meninggalkan pertanyaan legacy kosong dan mengimport soal dari Excel setelah membuat asesmen.</p>
    </div>

    <div class="field-group">
      <label>
        <input type="checkbox" name="is_active">
        Aktifkan asesmen ini segera
      </label>
    </div>

    <div class="modal-footer" style="padding:0; margin-top:20px; border:none;">
      <a href="{{ route('ebk.asesmen.index') }}" class="btn btn-secondary">Kembali</a>
      <button type="submit" class="btn btn-primary">Simpan Asesmen</button>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
function addQuestion() {
  const list = document.getElementById('question-list');
  const index = list.querySelectorAll('input[name="questions[]"]').length + 1;
  const wrapper = document.createElement('div');
  wrapper.className = 'field-group';
  wrapper.style = 'margin-bottom:10px; display:flex; gap:10px; align-items:flex-start;';
  wrapper.innerHTML = `
    <input type="text" name="questions[]" class="form-control" placeholder="Pertanyaan ${index}" required>
    <button type="button" class="btn btn-secondary btn-sm" onclick="removeQuestion(this)">Hapus</button>
  `;
  list.appendChild(wrapper);
}

function removeQuestion(button) {
  button.closest('.field-group').remove();
}
</script>
@endpush
