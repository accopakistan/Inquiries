{{-- filepath: resources/views/inquiry-by-type.blade.php --}}
@extends('layout.master')

@section('title', $projectType->title ?? 'Category')

@section('content')
<x-page-header :title="$projectType->title ?? 'Unknown category'" :subtitle="number_format($data->total()) . ' ' . Str::plural('inquiry', $data->total()) . ' in this category · newest first'">
    <x-slot name="actions">
        @if($projectType)
            <form method="POST" action="{{ route('inquiries.exportProjectType') }}">
                @csrf
                <input type="hidden" name="project_type" value="{{ $projectType->id }}">
                <button type="submit" class="acco-btn"><i class="bi bi-filetype-csv"></i>Export CSV</button>
            </form>
            <a href="{{ url('/inquiries') . '?type=' . $projectType->id }}" class="acco-btn"><i class="bi bi-funnel"></i>Filter by status</a>
        @endif
        <a href="{{ url('/add-inquiry') }}" class="acco-btn acco-btn-primary"><i class="bi bi-plus-lg"></i>New inquiry</a>
    </x-slot>
</x-page-header>

<nav class="acco-chips chip-scroll" aria-label="Choose a category">
    @foreach($sidebarProjectTypes as $type)
        <a href="{{ url('/inquiry-by-type', $type->id) }}" class="acco-chip {{ optional($projectType)->id == $type->id ? 'active' : '' }}">{{ $type->title }}</a>
    @endforeach
</nav>

@include('partials.inquiry-list', ['data' => $data, 'emptyTitle' => 'No inquiries in this category', 'emptyText' => 'Inquiries you file under ' . ($projectType->title ?? 'this category') . ' will show here.'])
@endsection
