@props(['title', 'subtitle' => null])
<div {{ $attributes->merge(['class' => 'acco-page-header']) }}>
    <div>
        <h1>{{ $title }}</h1>
        @if($subtitle)<p>{{ $subtitle }}</p>@endif
    </div>
    @isset($actions)<div class="acts">{{ $actions }}</div>@endisset
</div>
