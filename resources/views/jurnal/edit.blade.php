@extends('layouts.pkl')
@section('judul', 'Ubah jurnal')
@section('subjudul', 'Jurnal yang sudah diverifikasi tidak bisa diubah.')
@section('content')
<div class="panel panel-pad form-wrap">
  <form method="POST" action="{{ route('jurnal.update', $jurnal) }}" enctype="multipart/form-data">@method('PUT')@include('jurnal._form')</form>
</div>
@endsection
