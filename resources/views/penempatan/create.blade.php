@extends('layouts.pkl')
@section('judul', 'Tambah penempatan')
@section('subjudul', 'Tentukan tempat PKL dan guru pembimbing untuk siswa.')
@section('content')
<div class="panel panel-pad form-wrap">
  <form method="POST" action="{{ route('penempatan.store') }}">@include('penempatan._form')</form>
</div>
@endsection
