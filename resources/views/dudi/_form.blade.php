@csrf
@include('partials.input', ['name' => 'nama', 'label' => 'Nama DUDI', 'value' => $dudi->nama ?? ''])
<div class="mb-3">
  <label class="form-label">Alamat</label>
  <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $dudi->alamat ?? '') }}</textarea>
  @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
@include('partials.input', ['name' => 'kontak', 'label' => 'Kontak', 'value' => $dudi->kontak ?? ''])
@include('partials.input', ['name' => 'kuota', 'label' => 'Kuota siswa', 'type' => 'number', 'value' => $dudi->kuota ?? 1])
<div class="form-check mb-3">
  <input class="form-check-input" type="checkbox" name="direkomendasikan" value="1" id="rek" @checked(old('direkomendasikan', $dudi->direkomendasikan ?? false))>
  <label class="form-check-label" for="rek">Rekomendasi sekolah (tampil paling atas untuk siswa)</label>
</div>
<div class="form-actions">
  <button class="btn btn-primary">Simpan</button>
  <a href="{{ route('dudi.index') }}" class="btn btn-ghost">Batal</a>
</div>
