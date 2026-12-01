@extends('layouts.pkl')
@section('judul', 'Ubah penempatan')

@section('content')
<div class="panel panel-pad form-wrap">
  <form method="POST" action="{{ route('penempatan.update', $penempatan) }}">@method('PUT')@include('penempatan._form')</form>
</div>
@endsection
