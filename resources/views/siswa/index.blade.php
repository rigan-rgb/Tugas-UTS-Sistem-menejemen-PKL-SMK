@extends('layouts.pkl')
@section('judul', 'Data siswa')
@section('subjudul', 'Siswa peserta PKL beserta akun loginnya.')
@section('aksi')<a href="{{ route('siswa.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah siswa</a>@endsection
@section('content')
<div class="panel">
  <div class="table-responsive">
  <table class="table tabel align-middle">
    <thead><tr><th>NIS</th><th>Nama</th><th>Kelas</th><th>Jurusan</th><th>Email</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse($daftar as $s)
      <tr>
        <td class="num">{{ $s->nis }}</td><td class="cell-main">{{ $s->nama }}</td><td>{{ $s->kelas }}</td><td>{{ $s->jurusan }}</td>
        <td>{{ $s->user->email ?? '-' }}</td>
        <td><div class="aksi">
          <a href="{{ route('siswa.edit', $s) }}" class="btn-icon" title="Ubah"><i class="bi bi-pencil"></i></a>
          <form action="{{ route('siswa.destroy', $s) }}" method="POST" onsubmit="return confirm('Hapus siswa ini?')">
            @csrf @method('DELETE')
            <button class="btn-icon danger" title="Hapus"><i class="bi bi-trash"></i></button>
          </form>
        </div></td>
      </tr>
    @empty
      <tr><td colspan="6"><div class="empty"><i class="bi bi-people"></i>Belum ada data siswa.</div></td></tr>
    @endforelse
    </tbody>
  </table>
  </div>
</div>
<div class="mt-3">{{ $daftar->links('pagination::bootstrap-5') }}</div>
@endsection
