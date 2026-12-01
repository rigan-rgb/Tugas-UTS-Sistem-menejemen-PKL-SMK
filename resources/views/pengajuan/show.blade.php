@extends('layouts.pkl')
@php $chip = ['menunggu' => 'chip-wait', 'disetujui' => 'chip-ok', 'ditolak' => 'chip-bad', 'dibatalkan' => 'chip-off']; $p = $pengajuan; @endphp
@section('judul', 'Detail pengajuan')
@section('aksi')<a href="{{ route('pengajuan.index') }}" class="btn btn-ghost"><i class="bi bi-arrow-left"></i> Kembali</a>@endsection
@section('content')
@error('umum')<div class="notice bad">{{ $message }}</div>@enderror

<div class="panel panel-pad form-wrap-lg mb-4">
  <dl class="detail-grid">
    <dt>Siswa</dt><dd class="cell-main">{{ $p->siswa->nama }} <span class="cell-sub fw-normal">NIS {{ $p->siswa->nis }}</span></dd>
    <dt>Kelas / jurusan</dt><dd>{{ $p->siswa->kelas }} - {{ $p->siswa->jurusan }}</dd>
    <dt>Tujuan PKL</dt>
    <dd>
      <div class="cell-main">{{ $p->tujuan }} @if($p->adalahUsulan())<span class="chip chip-off ms-1">Usulan sendiri</span>@endif</div>
      @if($p->adalahUsulan())
        <div>{{ $p->alamat_usulan }}</div><div class="cell-sub">Kontak: {{ $p->kontak_usulan }}</div>
      @elseif($p->dudi)
        <div>{{ $p->dudi->alamat }}</div>
        @if($p->status === 'menunggu')<div class="cell-sub">Sisa kuota saat ini: {{ $sisaKuota }} dari {{ $p->dudi->kuota }}</div>@endif
      @endif
    </dd>
    <dt>Alasan siswa</dt><dd>{{ $p->alasan }}</dd>
    <dt>Diajukan</dt><dd>{{ $p->created_at->format('d/m/Y H:i') }}</dd>
    <dt>Status</dt><dd><span class="chip {{ $chip[$p->status] }}">{{ ucfirst($p->status) }}</span></dd>
    @if($p->status !== 'menunggu' && $p->diproses_pada)
      <dt>Diputuskan</dt><dd>{{ $p->diproses_pada->format('d/m/Y H:i') }}@if($p->pemroses) oleh {{ $p->pemroses->name }}@endif</dd>
    @endif
    @if($p->catatan_admin)<dt>Catatan admin</dt><dd>{{ $p->catatan_admin }}</dd>@endif
  </dl>
</div>

@if($p->status === 'menunggu')
<div class="row g-4">
  <div class="col-lg-7">
    <div class="panel panel-pad">
      <h2 class="panel-title mb-3">Setujui</h2>
      <form method="POST" action="{{ route('pengajuan.setujui', $p) }}">
        @csrf @method('PATCH')
        @unless($p->dudi_id)
          @include('partials.input', ['name' => 'kuota', 'label' => 'Kuota DUDI baru', 'type' => 'number', 'value' => 1, 'hint' => 'DUDI ini akan ditambahkan ke data DUDI dengan kuota tersebut.'])
        @endunless
        <div class="mb-3">
          <label class="form-label">Guru pembimbing</label>
          <select name="guru_id" class="form-select @error('guru_id') is-invalid @enderror">
            <option value="">Belum ditentukan</option>
            @foreach($daftarGuru as $g)<option value="{{ $g->id }}" @selected(old('guru_id') == $g->id)>{{ $g->name }}</option>@endforeach
          </select>
          @error('guru_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row">
          <div class="col-sm-6">@include('partials.input', ['name' => 'tgl_mulai', 'label' => 'Tanggal mulai', 'type' => 'date'])</div>
          <div class="col-sm-6">@include('partials.input', ['name' => 'tgl_selesai', 'label' => 'Tanggal selesai', 'type' => 'date'])</div>
        </div>
        <div class="mb-3">
          <label class="form-label">Catatan (opsional)</label>
          <textarea name="catatan" rows="2" class="form-control">{{ old('catatan') }}</textarea>
        </div>
        <button class="btn btn-success"><i class="bi bi-check2"></i> Setujui dan buat penempatan</button>
      </form>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="panel panel-pad">
      <h2 class="panel-title mb-3">Tolak</h2>
      <form method="POST" action="{{ route('pengajuan.tolak', $p) }}" onsubmit="return confirm('Tolak pengajuan ini?')">
        @csrf @method('PATCH')
        <div class="mb-3">
          <label class="form-label">Alasan penolakan</label>
          <textarea name="catatan" rows="4" class="form-control @error('catatan') is-invalid @enderror"></textarea>
          @error('catatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
          <div class="form-hint">Alasan ini akan dilihat siswa.</div>
        </div>
        <button class="btn btn-ghost" style="color:#B42318;border-color:#F3B8B8"><i class="bi bi-x-lg"></i> Tolak pengajuan</button>
      </form>
    </div>
  </div>
</div>
@endif
@endsection
