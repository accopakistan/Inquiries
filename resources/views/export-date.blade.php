{{-- filepath: resources/views/export-date.blade.php --}}
@extends('layout.master')

@section('title', 'Export by date')

@section('content')
<x-page-header title="Export" subtitle="Download inquiries as a spreadsheet." />
@include('partials.export-tabs')

<div class="acco-card form-card">
    <h2 class="form-card-title">Phone numbers by date</h2>
    <p class="sec-note">A CSV of the phone numbers of every inquiry received between two dates, for bulk messages.</p>
    <form method="POST" action="{{ route('inquiries.exportDate') }}">
        @csrf
        <div class="form-row">
            <x-field label="From" for="start_date" :required="true">
                <input type="date" name="start_date" id="start_date" class="acco-input" value="{{ old('start_date', now()->startOfMonth()->format('Y-m-d')) }}" required>
            </x-field>
            <x-field label="To" for="end_date" :required="true">
                <input type="date" name="end_date" id="end_date" class="acco-input" value="{{ old('end_date', now()->format('Y-m-d')) }}" required>
            </x-field>
        </div>
        <div class="form-actions">
            <button type="submit" class="acco-btn acco-btn-primary"><i class="bi bi-download"></i>Download CSV</button>
        </div>
    </form>
</div>
@endsection
