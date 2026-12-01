@extends('layouts.pkl')
@section('judul', 'Dashboard')
@section('subjudul', 'Selamat datang, ' . auth()->user()->name . '.')
@section('aksi')
  @if(auth()->user()->role === 'siswa')
    <a href="{{ route('jurnal.create') }}" class="btn btn-cta"><i class="bi bi-plus-lg"></i> Tulis jurnal</a>
  @endif
@endsection
@section('content')
@if(auth()->user()->role === 'admin' && $pengajuanMenunggu > 0)
  <div class="notice"><div><i class="bi bi-send-check"></i> <strong>{{ $pengajuanMenunggu }}</strong> pengajuan PKL menunggu keputusan Anda.</div>
    <a href="{{ route('pengajuan.index', ['status' => 'menunggu']) }}" class="btn btn-primary btn-sm">Tinjau</a></div>
@endif
@if(auth()->user()->role === 'siswa')
  @if($pengajuanSaya && $pengajuanSaya->status === 'menunggu')
    <div class="notice info"><div><i class="bi bi-hourglass-split"></i> Pengajuan PKL ke <strong>{{ $pengajuanSaya->tujuan }}</strong> sedang menunggu keputusan admin.</div>
      <a href="{{ route('pengajuan.index') }}" class="btn btn-ghost btn-sm">Lihat</a></div>
  @elseif($pengajuanSaya && $pengajuanSaya->status === 'ditolak' && !$punyaPenempatan)
    <div class="notice bad"><div><i class="bi bi-x-circle"></i> Pengajuan ke <strong>{{ $pengajuanSaya->tujuan }}</strong> ditolak. {{ $pengajuanSaya->catatan_admin }}</div>
      <a href="{{ route('pengajuan.create') }}" class="btn btn-primary btn-sm">Ajukan lagi</a></div>
  @elseif(!$punyaPenempatan && !$pengajuanSaya)
    <div class="notice info"><div><i class="bi bi-info-circle"></i> Anda belum mengajukan tempat PKL.</div>
      <a href="{{ route('pengajuan.create') }}" class="btn btn-primary btn-sm">Ajukan sekarang</a></div>
  @endif
@endif
<div class="panel mb-4">
  <div class="stat-strip">
    <div class="stat"><div class="stat-num">{{ $jmlSiswa }}</div><div class="stat-label">Siswa</div></div>
    <div class="stat"><div class="stat-num">{{ $jmlDudi }}</div><div class="stat-label">DUDI</div></div>
    <div class="stat"><div class="stat-num">{{ $jmlPenempatan }}</div><div class="stat-label">PKL berjalan</div></div>
    <div class="stat hot"><div class="stat-num">{{ $jmlJurnalBelum }}</div><div class="stat-label">Jurnal menunggu verifikasi</div></div>
  </div>
</div>

<div class="panel">
  <div class="panel-head">
    <h2 class="panel-title">Jurnal terbaru</h2>
    <a href="{{ route('jurnal.index') }}" class="btn btn-ghost btn-sm">Lihat semua</a>
  </div>
  @forelse($jurnalTerbaru as $j)
    <div class="log-row">
      <div class="log-date"><b>{{ $j->tanggal->format('d') }}</b><small>{{ $j->tanggal->format('M Y') }}</small></div>
      <div class="log-body">
        <div class="cell-main">{{ $j->penempatan->siswa->nama }} <span class="cell-sub fw-normal">di {{ $j->penempatan->dudi->nama }}</span></div>
        <div class="text-truncate">{{ $j->kegiatan }}</div>
      </div>
      <div class="d-flex gap-2 align-items-center">
        @if($j->berkas_path)<i class="bi bi-paperclip text-muted" title="Ada berkas"></i>@endif
        @if($j->diverifikasi)<span class="chip chip-ok">Terverifikasi</span>@else<span class="chip chip-wait">Menunggu</span>@endif
      </div>
    </div>
  @empty
    <div class="empty"><i class="bi bi-journal"></i>Belum ada jurnal.</div>
  @endforelse
</div>
@endsection
