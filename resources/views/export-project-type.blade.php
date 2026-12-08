{{-- filepath: resources/views/export-project-type.blade.php --}}
@extends('layout.master')

@section('title', 'Export by category')

@section('content')
<x-page-header title="Export" subtitle="Download inquiries as a spreadsheet." />
@include('partials.export-tabs')

<div class="acco-card form-card">
    <h2 class="form-card-title">By category</h2>
    <p class="sec-note">A CSV of every inquiry in one category.</p>
    <form method="POST" action="{{ route('inquiries.exportProjectType') }}">
        @csrf
        <x-field label="Category" for="project_type" :required="true">
            <select name="project_type" id="project_type" class="acco-input" required>
                <option value="">Choose a category</option>
                @foreach($projectTypes as $pt)
                    <option value="{{ $pt->id }}" @selected(old('project_type') == $pt->id)>{{ $pt->title }}</option>
                @endforeach
            </select>
        </x-field>
        <div class="form-actions">
            <button type="submit" class="acco-btn acco-btn-primary"><i class="bi bi-download"></i>Download CSV</button>
        </div>
    </form>
</div>
@endsection
