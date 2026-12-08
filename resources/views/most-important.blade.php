{{-- filepath: resources/views/most-important.blade.php --}}
@extends('layout.master')

@section('title', 'Most important')

@section('content')
<x-page-header title="Most important" :subtitle="number_format($data->total()) . ' open ' . Str::plural('inquiry', $data->total()) . ' with credibility of 80% or more, highest first'">
    <x-slot name="actions">
        <a href="{{ url('/add-inquiry') }}" class="acco-btn acco-btn-primary"><i class="bi bi-plus-lg"></i>New inquiry</a>
    </x-slot>
</x-page-header>

<p class="page-note"><i class="bi bi-info-circle"></i>Inquiries already in progress or completed are left out, so this list is the strongest leads still to win.</p>

@include('partials.inquiry-list', ['data' => $data, 'emptyTitle' => 'No strong open leads', 'emptyText' => 'Inquiries rated 80% or more that are not yet in progress or completed will show here.'])
@endsection
