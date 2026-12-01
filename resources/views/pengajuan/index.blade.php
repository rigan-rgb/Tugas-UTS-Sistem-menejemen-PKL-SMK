@extends('layouts.pkl')
@php $role = auth()->user()->role; $chip = ['menunggu' => 'chip-wait', 'disetujui' => 'chip-ok', 'ditolak' => 'chip-bad', 'dibatalkan' => 'chip-off']; @endphp
@section('judul', 'Pengajuan PKL')
@section('subjudul', $role === 'siswa' ? 'Ajukan tempat PKL dan pantau keputusannya.' : 'Tinjau pengajuan tempat PKL dari siswa.')
@section('aksi')
  @if($role === 'siswa')<a href="{{ route('pengajuan.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Ajukan PKL</a>@endif
@endsection
@section('content')
@if($role === 'admin')
  <div class="filter-tabs">
    <a href="{{ route('pengajuan.index') }}" class="{{ !$status ? 'active' : '' }}">Semua</a>
    @foreach(['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak', 'dibatalkan' => 'Dibatalkan'] as $k => $v)
      <a href="{{ route('pengajuan.index', ['status' => $k]) }}" class="{{ $status === $k ? 'active' : '' }}">{{ $v }}</a>
    @endforeach
  </div>
@endif
<div class="panel">
  <div class="table-responsive">
  <table class="table tabel align-middle">
    <thead><tr>
      <th>Diajukan</th>@if($role === 'admin')<th>Siswa</th>@endif<th>Tujuan PKL</th><th>Alasan</th><th>Status</th>@if($role === 'siswa')<th>Catatan admin</th>@endif<th class="text-end">Aksi</th>
    </tr></thead>
    <tbody>
    @forelse($daftar as $p)
      <tr>
        <td class="num">{{ $p->created_at->format('d/m/Y') }}</td>
        @if($role === 'admin')<td><div class="cell-main">{{ $p->siswa->nama }}</div><div class="cell-sub">{{ $p->siswa->kelas }}</div></td>@endif
        <td>
          <div class="cell-main">{{ $p->tujuan }}</div>
          @if($p->adalahUsulan())<span class="chip chip-off mt-1">Usulan sendiri</span>@endif
        </td>
        <td class="cell-text">{{ \Illuminate\Support\Str::limit($p->alasan, 70) }}</td>
        <td><span class="chip {{ $chip[$p->status] }}">{{ ucfirst($p->status) }}</span></td>
        @if($role === 'siswa')<td class="cell-text">{{ $p->catatan_admin ?: '-' }}</td>@endif
        <td><div class="aksi">
          @if($role === 'admin')
            <a href="{{ route('pengajuan.show', $p) }}" class="btn {{ $p->status === 'menunggu' ? 'btn-primary' : 'btn-ghost' }} btn-sm">{{ $p->status === 'menunggu' ? 'Proses' : 'Detail' }}</a>
          @elseif($p->status === 'menunggu')
            <form action="{{ route('pengajuan.batal', $p) }}" method="POST" onsubmit="return confirm('Batalkan pengajuan ini?')">
              @csrf @method('PATCH')
              <button class="btn btn-ghost btn-sm">Batalkan</button>
            </form>
          @endif
        </div></td>
      </tr>
    @empty
      <tr><td colspan="7"><div class="empty"><i class="bi bi-send"></i>Belum ada pengajuan.@if($role === 'siswa') Ajukan tempat PKL pertamamu.@endif</div></td></tr>
    @endforelse
    </tbody>
  </table>
  </div>
</div>
<div class="mt-3">{{ $daftar->links('pagination::bootstrap-5') }}</div>
@endsection
