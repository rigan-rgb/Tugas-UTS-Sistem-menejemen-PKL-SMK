@php $adaLogo = file_exists(public_path('img/logo.png')); @endphp
<span class="brand-mark {{ $adaLogo ? 'has-img' : '' }}">
  @if($adaLogo)<img src="{{ asset('img/logo.png') }}" alt="Logo SMKN 1 Gantar" class="logo-img">@else P @endif
</span>
