@extends('layouts.pkl')
@section('judul', 'Ajukan tempat PKL')
@section('subjudul', 'Pilih dari daftar DUDI sekolah atau usulkan tempat sendiri. Admin yang memutuskan.')
@section('content')
<div class="panel panel-pad form-wrap-lg">
  @if($blokir)
    <div class="notice bad mb-0"><div><i class="bi bi-info-circle"></i> {{ $blokir }}</div>
      <a href="{{ route('pengajuan.index') }}" class="btn btn-ghost btn-sm">Lihat pengajuan saya</a></div>
  @else
  <form method="POST" action="{{ route('pengajuan.store') }}">
    @csrf
    @error('umum')<div class="notice bad">{{ $message }}</div>@enderror

    @php $tipe = old('tipe', 'daftar'); @endphp
    <div class="btn-group w-100 mb-4" role="group">
      <input type="radio" class="btn-check" name="tipe" id="tipe-daftar" value="daftar" @checked($tipe === 'daftar')>
      <label class="btn btn-ghost" for="tipe-daftar">Pilih dari daftar sekolah</label>
      <input type="radio" class="btn-check" name="tipe" id="tipe-usulan" value="usulan" @checked($tipe === 'usulan')>
      <label class="btn btn-ghost" for="tipe-usulan">Usulkan DUDI sendiri</label>
    </div>

    {{-- Pilih dari daftar --}}
    <div id="sec-daftar" class="mb-3">
      <input type="search" id="cari" class="form-control mb-2" placeholder="Cari nama atau alamat DUDI">
      <div class="dudi-list @error('dudi_id') border-danger @enderror">
        @forelse($daftarDudi as $d)
          @php $sisa = $d->kuota - $d->terisi; @endphp
          <label class="dudi-opt {{ $sisa <= 0 ? 'full' : '' }}" data-teks="{{ strtolower($d->nama.' '.$d->alamat) }}">
            <input type="radio" name="dudi_id" value="{{ $d->id }}" class="form-check-input" @checked(old('dudi_id') == $d->id) @disabled($sisa <= 0)>
            <span class="grow">
              <span class="cell-main d-block">{{ $d->nama }}</span>
              <span class="cell-sub d-block">{{ $d->alamat }}</span>
              <span class="d-flex gap-1 flex-wrap mt-1">
                @if($d->direkomendasikan)<span class="chip chip-ok"><i class="bi bi-star-fill"></i> Rekomendasi sekolah</span>@endif
                @if($sisa > 0)<span class="chip chip-off">Sisa kuota {{ $sisa }}</span>@else<span class="chip chip-bad">Kuota penuh</span>@endif
              </span>
            </span>
          </label>
        @empty
          <div class="empty">Belum ada data DUDI. Gunakan usulan sendiri.</div>
        @endforelse
      </div>
      @error('dudi_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    {{-- Usulan sendiri --}}
    <div id="sec-usulan">
      @include('partials.input', ['name' => 'nama_usulan', 'label' => 'Nama perusahaan / instansi'])
      <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="alamat_usulan" rows="2" class="form-control @error('alamat_usulan') is-invalid @enderror">{{ old('alamat_usulan') }}</textarea>
        @error('alamat_usulan')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      @include('partials.input', ['name' => 'kontak_usulan', 'label' => 'Kontak (telepon / email)'])
    </div>

    <div class="mb-3">
      <label class="form-label">Alasan memilih tempat ini</label>
      <textarea name="alasan" rows="4" class="form-control @error('alasan') is-invalid @enderror">{{ old('alasan') }}</textarea>
      @error('alasan')<div class="invalid-feedback">{{ $message }}</div>@enderror
      <div class="form-hint">Minimal 10 karakter. Misalnya: sesuai jurusan, dekat rumah, atau sudah ada kenalan.</div>
    </div>

    <div class="form-actions">
      <button class="btn btn-primary">Kirim pengajuan</button>
      <a href="{{ route('pengajuan.index') }}" class="btn btn-ghost">Batal</a>
    </div>
  </form>
  <script>
    const secDaftar = document.getElementById('sec-daftar'), secUsulan = document.getElementById('sec-usulan');
    const radios = document.querySelectorAll('input[name=tipe]');
    function tampil() {
      const usulan = document.getElementById('tipe-usulan').checked;
      secDaftar.style.display = usulan ? 'none' : '';
      secUsulan.style.display = usulan ? '' : 'none';
    }
    radios.forEach(r => r.addEventListener('change', tampil));
    tampil();
    document.getElementById('cari').addEventListener('input', e => {
      const k = e.target.value.trim().toLowerCase();
      document.querySelectorAll('.dudi-opt').forEach(el => { el.style.display = el.dataset.teks.includes(k) ? '' : 'none'; });
    });
  </script>
  @endif
</div>
@endsection
