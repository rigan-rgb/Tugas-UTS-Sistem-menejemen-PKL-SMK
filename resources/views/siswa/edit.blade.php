@extends('layouts.pkl')
@section('judul', 'Ubah siswa')
@section('content')
<div class="panel panel-pad form-wrap">
  <form method="POST" action="{{ route('siswa.update', $siswa) }}">@method('PUT')@include('siswa._form')</form>
</div>
@endsection
