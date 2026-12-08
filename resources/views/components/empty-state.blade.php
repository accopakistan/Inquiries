@props(['icon' => 'bi-inbox', 'title', 'text' => null])
<div {{ $attributes->merge(['class' => 'acco-empty']) }}>
    <div class="ic" aria-hidden="true"><i class="bi {{ $icon }}"></i></div>
    <h3>{{ $title }}</h3>
    @if($text)<p>{{ $text }}</p>@endif
    {{ $slot }}
</div>
