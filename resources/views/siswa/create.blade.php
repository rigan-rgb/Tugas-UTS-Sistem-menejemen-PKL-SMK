@extends('layouts.pkl')
@section('judul', 'Tambah siswa')
@section('subjudul', 'Akun login siswa dibuat otomatis dari email dan password di bawah.')
@section('content')
<div class="panel panel-pad form-wrap">
  <form method="POST" action="{{ route('siswa.store') }}">@include('siswa._form')</form>
</div>
@endsection
