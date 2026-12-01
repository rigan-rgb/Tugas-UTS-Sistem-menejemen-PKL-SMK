@csrf
@include('partials.input', ['name' => 'nis', 'label' => 'NIS', 'value' => $siswa->nis ?? ''])
@include('partials.input', ['name' => 'nama', 'label' => 'Nama', 'value' => $siswa->nama ?? ''])
@include('partials.input', ['name' => 'kelas', 'label' => 'Kelas', 'value' => $siswa->kelas ?? ''])
@include('partials.input', ['name' => 'jurusan', 'label' => 'Jurusan', 'value' => $siswa->jurusan ?? ''])
@unless(isset($siswa))
  @include('partials.input', ['name' => 'email', 'label' => 'Email (untuk login siswa)', 'type' => 'email'])
  @include('partials.input', ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'hint' => 'Minimal 6 karakter.'])
@endunless
<div class="form-actions">
  <button class="btn btn-primary">Simpan</button>
  <a href="{{ route('siswa.index') }}" class="btn btn-ghost">Batal</a>
</div>
