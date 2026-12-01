@extends('layouts.pkl')
@section('judul', 'Tambah DUDI')

@section('content')
<div class="panel panel-pad form-wrap">
  <form method="POST" action="{{ route('dudi.store') }}">@include('dudi._form')</form>
</div>
@endsection
