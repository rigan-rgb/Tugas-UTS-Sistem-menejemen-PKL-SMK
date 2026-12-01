@php $t = $type ?? 'text'; @endphp
<div class="mb-3">
  <label class="form-label">{{ $label }}</label>
  <input type="{{ $t }}" name="{{ $name }}" value="{{ $t === 'password' ? '' : old($name, $value ?? '') }}"
         class="form-control @error($name) is-invalid @enderror">
  @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
  @isset($hint)<div class="form-hint">{{ $hint }}</div>@endisset
</div>
