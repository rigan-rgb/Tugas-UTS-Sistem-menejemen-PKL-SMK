@extends('layouts.pkl')
@section('judul', 'Ubah DUDI')

@section('content')
<div class="panel panel-pad form-wrap">
  <form method="POST" action="{{ route('dudi.update', $dudi) }}">@method('PUT')@include('dudi._form')</form>
</div>
@endsection
