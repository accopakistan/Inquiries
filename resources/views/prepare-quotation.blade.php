{{-- filepath: resources/views/prepare-quotation.blade.php --}}
@extends('layout.master')

@section('title', 'Prepare quotation')
@section('back', route('inquiry.view', $inquiry->id))

@section('content')
<x-page-header title="Which quotation?" :subtitle="$inquiry->name . ' · #' . $inquiry->id . ' · ' . ($inquiry->projectType->title ?? 'No category') . '. This category has no quotation of its own, so pick one.'" />

<div class="choice-grid">
    @foreach($pages as $key => $p)
        <a href="{{ route('inquiry.quotation', ['id' => $inquiry->id, 'page' => $key]) }}" class="acco-card choice-card">
            <span class="choice-ic"><i class="bi {{ $p['icon'] }}"></i></span>
            <b>{{ $p['label'] }}</b>
            <span>Opens the {{ strtolower($p['label']) }} quotation with this client, location and plot details filled in.</span>
            <i class="bi bi-arrow-right choice-go" aria-hidden="true"></i>
        </a>
    @endforeach
</div>

<div><a href="{{ route('inquiry.view', $inquiry->id) }}" class="acco-btn"><i class="bi bi-arrow-left"></i>Back to inquiry</a></div>
@endsection
