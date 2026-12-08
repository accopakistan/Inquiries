@props(['label', 'for', 'name' => null, 'hint' => null, 'required' => false])
@php $key = $name ?? $for; @endphp
<div class="acco-field">
    <label for="{{ $for }}">{{ $label }}@if($required) <span aria-hidden="true">*</span>@endif</label>
    {{ $slot }}
    @if($hint)<span class="hint">{{ $hint }}</span>@endif
    @error($key)<span class="err" role="alert">{{ $message }}</span>@enderror
</div>
