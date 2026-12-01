@extends('layouts.pkl')
@section('judul', 'Penempatan PKL')
@section('subjudul', 'Siswa, tempat PKL, dan guru pembimbingnya.')
@php $admin = auth()->user()->role === 'admin'; @endphp
@section('aksi')@if($admin)<a href="{{ route('penempatan.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah penempatan</a>@endif @endsection
@section('content')
<div class="panel">
  <div class="table-responsive">
  <table class="table tabel align-middle">
    <thead><tr><th>Siswa</th><th>DUDI</th><th>Guru pembimbing</th><th>Periode</th><th>Status</th>@if($admin)<th class="text-end">Aksi</th>@endif</tr></thead>
    <tbody>
    @forelse($daftar as $p)
      <tr>
        <td class="cell-main">{{ $p->siswa->nama }}</td><td>{{ $p->dudi->nama }}</td><td>{{ $p->guru->name ?? '-' }}</td>
        <td class="num">{{ $p->tgl_mulai->format('d/m/Y') }} - {{ $p->tgl_selesai->format('d/m/Y') }}</td>
        <td><span class="chip {{ $p->status === 'berjalan' ? 'chip-ok' : 'chip-off' }}">{{ ucfirst($p->status) }}</span></td>
        @if($admin)
        <td><div class="aksi">
          <a href="{{ route('penempatan.edit', $p) }}" class="btn-icon" title="Ubah"><i class="bi bi-pencil"></i></a>
          <form action="{{ route('penempatan.destroy', $p) }}" method="POST" onsubmit="return confirm('Hapus penempatan ini?')">
            @csrf @method('DELETE')
            <button class="btn-icon danger" title="Hapus"><i class="bi bi-trash"></i></button>
          </form>
        </div></td>
        @endif
      </tr>
    @empty
      <tr><td colspan="6"><div class="empty"><i class="bi bi-signpost-split"></i>Belum ada penempatan.</div></td></tr>
    @endforelse
    </tbody>
  </table>
  </div>
</div>
<div class="mt-3">{{ $daftar->links('pagination::bootstrap-5') }}</div>
@endsection
