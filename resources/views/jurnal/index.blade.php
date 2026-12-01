@extends('layouts.pkl')
@section('judul', 'Jurnal PKL')
@section('subjudul', 'Catatan kegiatan harian beserta berkas laporan.')
@php $role = auth()->user()->role; @endphp
@section('aksi')
  @if($role === 'siswa')<a href="{{ route('jurnal.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah jurnal</a>@endif
@endsection
@section('content')
<div class="panel">
  <div class="table-responsive">
  <table class="table tabel align-middle">
    <thead><tr>
      <th>Tanggal</th>@if($role !== 'siswa')<th>Siswa</th>@endif<th>DUDI</th><th>Kegiatan</th><th>Berkas</th><th>Status</th><th class="text-end">Aksi</th>
    </tr></thead>
    <tbody>
    @forelse($daftar as $j)
      <tr>
        <td class="num">{{ $j->tanggal->format('d/m/Y') }}</td>
        @if($role !== 'siswa')<td class="cell-main">{{ $j->penempatan->siswa->nama }}</td>@endif
        <td>{{ $j->penempatan->dudi->nama }}</td>
        <td class="cell-text">{{ \Illuminate\Support\Str::limit($j->kegiatan, 90) }}</td>
        <td>
          @if($j->berkas_path)
            <a href="{{ route('jurnal.berkas', $j) }}" class="file-link" title="Unduh {{ $j->berkas_nama }}"><i class="bi bi-paperclip"></i><span>{{ $j->berkas_nama }}</span></a>
          @else<span class="muted-dash">-</span>@endif
        </td>
        <td>
          @if($j->diverifikasi)<span class="chip chip-ok"><i class="bi bi-check-circle-fill"></i> Terverifikasi</span>
          @else<span class="chip chip-wait">Menunggu</span>@endif
        </td>
        <td>
          <div class="aksi">
            @if($role === 'siswa' && !$j->diverifikasi)
              <a href="{{ route('jurnal.edit', $j) }}" class="btn-icon" title="Ubah"><i class="bi bi-pencil"></i></a>
              <form action="{{ route('jurnal.destroy', $j) }}" method="POST" onsubmit="return confirm('Hapus jurnal ini?')">
                @csrf @method('DELETE')
                <button class="btn-icon danger" title="Hapus"><i class="bi bi-trash"></i></button>
              </form>
            @endif
            @if(in_array($role, ['admin', 'guru']) && !$j->diverifikasi)
              <form action="{{ route('jurnal.verifikasi', $j) }}" method="POST">
                @csrf @method('PATCH')
                <button class="btn btn-success btn-sm"><i class="bi bi-check2"></i> Verifikasi</button>
              </form>
            @endif
          </div>
        </td>
      </tr>
    @empty
      <tr><td colspan="7"><div class="empty"><i class="bi bi-journal"></i>Belum ada jurnal.@if($role === 'siswa') Tulis jurnal pertamamu.@endif</div></td></tr>
    @endforelse
    </tbody>
  </table>
  </div>
</div>
<div class="mt-3">{{ $daftar->links('pagination::bootstrap-5') }}</div>
@endsection
