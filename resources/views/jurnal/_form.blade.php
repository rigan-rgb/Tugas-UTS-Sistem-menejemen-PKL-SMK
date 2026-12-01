@csrf
@php $j = $jurnal ?? null; @endphp
<div class="mb-3">
  <label class="form-label">Tempat PKL</label>
  <select name="penempatan_id" class="form-select @error('penempatan_id') is-invalid @enderror">
    <option value="">Pilih tempat PKL</option>
    @foreach($daftarPenempatan as $p)
      <option value="{{ $p->id }}" @selected(old('penempatan_id', $j->penempatan_id ?? ($daftarPenempatan->count() === 1 ? $p->id : '')) == $p->id)>{{ $p->dudi->nama }}</option>
    @endforeach
  </select>
  @error('penempatan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
@include('partials.input', ['name' => 'tanggal', 'label' => 'Tanggal', 'type' => 'date', 'value' => $j ? $j->tanggal->format('Y-m-d') : date('Y-m-d')])
<div class="mb-3">
  <label class="form-label">Kegiatan</label>
  <textarea name="kegiatan" rows="5" class="form-control @error('kegiatan') is-invalid @enderror">{{ old('kegiatan', $j->kegiatan ?? '') }}</textarea>
  @error('kegiatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
  <div class="form-hint">Minimal 10 karakter. Ceritakan apa yang dikerjakan hari ini.</div>
</div>

<div class="mb-3">
  <label class="form-label">Berkas laporan (opsional)</label>
  <div class="upload-box">
    @if($j && $j->berkas_path)
      <div class="current-file">
        <a href="{{ route('jurnal.berkas', $j) }}" class="file-link" style="max-width:none"><i class="bi bi-paperclip"></i><span>{{ $j->berkas_nama }}</span></a>
        <div class="form-check mb-0">
          <input class="form-check-input" type="checkbox" name="hapus_berkas" value="1" id="hapus_berkas">
          <label class="form-check-label" for="hapus_berkas">Hapus berkas ini</label>
        </div>
      </div>
      <div class="form-hint mb-2">Pilih berkas baru di bawah untuk menggantinya.</div>
    @endif
    <input type="file" name="berkas" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="form-control @error('berkas') is-invalid @enderror">
    @error('berkas')<div class="invalid-feedback">{{ $message }}</div>@enderror
    <div class="form-hint">PDF, DOC, DOCX, JPG, atau PNG. Maksimal 5 MB.</div>
  </div>
</div>

<div class="form-actions">
  <button class="btn btn-primary">Simpan</button>
  <a href="{{ route('jurnal.index') }}" class="btn btn-ghost">Batal</a>
</div>
