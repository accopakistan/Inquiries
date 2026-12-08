@props(['status'])
<span {{ $attributes->merge(['class' => 'acco-pill']) }} style="--c: {{ \App\Support\InquiryStatus::color($status) }}">{{ $status }}</span>
