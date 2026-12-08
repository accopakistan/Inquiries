{{-- filepath: resources/views/export-status.blade.php --}}
@extends('layout.master')

@section('title', 'Export by status')

@section('content')
<x-page-header title="Export" subtitle="Download inquiries as a spreadsheet." />
@include('partials.export-tabs')

<div class="acco-card form-card">
    <h2 class="form-card-title">By status</h2>
    <p class="sec-note">An Excel sheet set up for printing, with <b>ID, client name, contact number, project type and date of inquiry</b>, plus an empty <b>Remarks</b> column for handwritten notes.</p>
    <form method="POST" action="{{ route('inquiries.exportStatus') }}">
        @csrf
        <fieldset class="acco-field">
            <legend>Status <span aria-hidden="true">*</span></legend>
            <div class="acco-chips choice">
                @foreach(\App\Support\InquiryStatus::all() as $s)
                    <label class="acco-chip">
                        <input type="radio" name="status" value="{{ $s }}" @checked(old('status') === $s) required>
                        <span class="chip-dot" style="background: {{ \App\Support\InquiryStatus::color($s) }}"></span>{{ $s }}
                    </label>
                @endforeach
            </div>
        </fieldset>
        <div class="form-actions">
            <button type="submit" class="acco-btn acco-btn-primary"><i class="bi bi-download"></i>Download Excel</button>
        </div>
    </form>
</div>
@endsection
