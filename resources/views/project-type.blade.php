{{-- filepath: resources/views/project-type.blade.php --}}
@extends('layout.master')

@section('title', 'Categories')

@section('content')
@php $counts = collect($counts ?? []); @endphp
<x-page-header title="Categories" :subtitle="$projectType->count() . ' project ' . Str::plural('category', $projectType->count()) . ' used to sort inquiries'">
    <x-slot name="actions">
        <a href="{{ url('/add-project-type') }}" class="acco-btn acco-btn-primary"><i class="bi bi-plus-lg"></i>New category</a>
    </x-slot>
</x-page-header>

@if(session('success'))
    <div class="acco-flash" role="status"><i class="bi bi-check-circle-fill"></i>{{ session('success') }}</div>
@endif

@if($projectType->isEmpty())
    <div class="acco-card">
        <x-empty-state icon="bi-tags" title="No categories yet" text="Add categories such as Residential or Commercial to sort inquiries.">
            <a href="{{ url('/add-project-type') }}" class="acco-btn acco-btn-primary"><i class="bi bi-plus-lg"></i>New category</a>
        </x-empty-state>
    </div>
@else
    <ul class="cat-grid">
        @foreach($projectType->sortByDesc(fn ($t) => $counts[$t->id] ?? 0) as $item)
            <li class="acco-card cat-card">
                <a href="{{ url('/inquiry-by-type', $item->id) }}" class="cat-main">
                    <span class="cat-ic"><i class="bi bi-tag"></i></span>
                    <span class="cat-text"><b>{{ $item->title }}</b><span>{{ number_format($counts[$item->id] ?? 0) }} {{ Str::plural('inquiry', $counts[$item->id] ?? 0) }}</span></span>
                </a>
                <a href="{{ url('/update-project-type', $item->id) }}" class="ra" aria-label="Rename {{ $item->title }}" title="Rename"><i class="bi bi-pencil"></i></a>
            </li>
        @endforeach
    </ul>
    <p class="page-note"><i class="bi bi-info-circle"></i>Categories can be renamed but not deleted, so existing inquiries always keep their category.</p>
@endif
@endsection
