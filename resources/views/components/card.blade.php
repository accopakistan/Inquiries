@props(['title' => null, 'link' => null, 'linkLabel' => null])
<section {{ $attributes->merge(['class' => 'acco-card']) }}>
    @if($title)
        <div style="display:flex;align-items:center;gap:10px;padding:18px 20px 0">
            <h2 style="margin:0;font-size:16px;font-weight:700">{{ $title }}</h2>
            @if($link)<a href="{{ $link }}" style="margin-left:auto;font-weight:700;font-size:13.5px;text-decoration:none">{{ $linkLabel ?? 'View all' }}</a>@endif
        </div>
    @endif
    {{ $slot }}
</section>
