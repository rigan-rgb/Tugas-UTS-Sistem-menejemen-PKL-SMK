@extends('layouts.pkl')
@section('judul', 'Data DUDI')
@section('subjudul', 'Dunia usaha dan dunia industri tempat siswa PKL.')
@section('aksi')<a href="{{ route('dudi.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah DUDI</a>@endsection
@section('content')
<div class="panel">
  <div class="table-responsive">
  <table class="table tabel align-middle">
    <thead><tr><th>Nama</th><th>Alamat</th><th>Kontak</th><th>Kuota</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse($daftar as $d)
      <tr>
        <td class="cell-main">{{ $d->nama }} @if($d->direkomendasikan)<span class="chip chip-ok ms-1"><i class="bi bi-star-fill"></i> Rekomendasi</span>@endif</td><td class="cell-text">{{ $d->alamat }}</td><td class="num">{{ $d->kontak }}</td><td class="num">{{ $d->kuota }} siswa</td>
        <td><div class="aksi">
          <a href="{{ route('dudi.edit', $d) }}" class="btn-icon" title="Ubah"><i class="bi bi-pencil"></i></a>
          <form action="{{ route('dudi.destroy', $d) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
            @csrf @method('DELETE')
            <button class="btn-icon danger" title="Hapus"><i class="bi bi-trash"></i></button>
          </form>
        </div></td>
      </tr>
    @empty
      <tr><td colspan="5"><div class="empty"><i class="bi bi-buildings"></i>Belum ada data DUDI.</div></td></tr>
    @endforelse
    </tbody>
  </table>
  </div>
</div>
<div class="mt-3">{{ $daftar->links('pagination::bootstrap-5') }}</div>
@endsection
