@extends('layouts.pkl')
@section('judul', 'Tambah jurnal')
@section('subjudul', 'Catat kegiatan PKL dan lampirkan laporan jika ada.')
@section('content')
<div class="panel panel-pad form-wrap">
  <form method="POST" action="{{ route('jurnal.store') }}" enctype="multipart/form-data">@include('jurnal._form')</form>
</div>
@endsection
