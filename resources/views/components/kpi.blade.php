@props(['label', 'value', 'icon' => null, 'note' => null, 'href' => null])
@php $tag = $href ? 'a' : 'div'; @endphp
<{{ $tag }} @if($href) href="{{ $href }}" @endif {{ $attributes->merge(['class' => 'acco-card acco-kpi']) }} @if($href) style="text-decoration:none;color:inherit" @endif>
    <small>@if($icon)<i class="bi {{ $icon }}" aria-hidden="true"></i>@endif{{ $label }}</small>
    <b>{{ $value }}</b>
    @if($note)<em>{{ $note }}</em>@endif
</{{ $tag }}>
