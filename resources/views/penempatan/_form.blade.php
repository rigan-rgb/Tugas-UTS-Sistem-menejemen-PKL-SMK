@csrf
@php $p = $penempatan ?? null; @endphp
<div class="mb-3">
  <label class="form-label">Siswa</label>
  <select name="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror">
    <option value="">Pilih</option>
    @foreach($daftarSiswa as $s)
      <option value="{{ $s->id }}" @selected(old('siswa_id', $p->siswa_id ?? '') == $s->id)>{{ $s->nis }} - {{ $s->nama }}</option>
    @endforeach
  </select>
  @error('siswa_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
  <label class="form-label">DUDI</label>
  <select name="dudi_id" class="form-select @error('dudi_id') is-invalid @enderror">
    <option value="">Pilih</option>
    @foreach($daftarDudi as $d)
      <option value="{{ $d->id }}" @selected(old('dudi_id', $p->dudi_id ?? '') == $d->id)>{{ $d->nama }} (kuota {{ $d->kuota }})</option>
    @endforeach
  </select>
  @error('dudi_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
  <label class="form-label">Guru Pembimbing</label>
  <select name="guru_id" class="form-select @error('guru_id') is-invalid @enderror">
    <option value="">Belum ditentukan</option>
    @foreach($daftarGuru as $g)
      <option value="{{ $g->id }}" @selected(old('guru_id', $p->guru_id ?? '') == $g->id)>{{ $g->name }}</option>
    @endforeach
  </select>
  @error('guru_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
@include('partials.input', ['name' => 'tgl_mulai', 'label' => 'Tanggal Mulai', 'type' => 'date', 'value' => $p ? $p->tgl_mulai->format('Y-m-d') : ''])
@include('partials.input', ['name' => 'tgl_selesai', 'label' => 'Tanggal Selesai', 'type' => 'date', 'value' => $p ? $p->tgl_selesai->format('Y-m-d') : ''])
<div class="mb-3">
  <label class="form-label">Status</label>
  <select name="status" class="form-select @error('status') is-invalid @enderror">
    @foreach(['berjalan', 'selesai'] as $st)
      <option value="{{ $st }}" @selected(old('status', $p->status ?? 'berjalan') == $st)>{{ ucfirst($st) }}</option>
    @endforeach
  </select>
  @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="form-actions">
  <button class="btn btn-primary">Simpan</button>
  <a href="{{ route('penempatan.index') }}" class="btn btn-ghost">Batal</a>
</div>
