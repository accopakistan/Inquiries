{{-- filepath: resources/views/inquiry-by-status.blade.php --}}
@extends('layout.master')

@section('title', $selectedStatus ?: 'By status')

@section('content')
@php
    use App\Support\InquiryStatus;
    $counts = App\Models\Inquiry::selectRaw('status, COUNT(*) as count')->groupBy('status')->pluck('count', 'status');
@endphp

<x-page-header :title="$selectedStatus ?: 'All statuses'" :subtitle="number_format($data->total()) . ' ' . Str::plural('inquiry', $data->total()) . ($selectedStatus ? ' with this status' : ' in every status') . ' · newest first'">
    <x-slot name="actions">
        @if($selectedStatus)
            <form method="POST" action="{{ route('inquiries.exportStatus') }}">
                @csrf
                <input type="hidden" name="status" value="{{ $selectedStatus }}">
                <button type="submit" class="acco-btn"><i class="bi bi-file-earmark-excel"></i>Export Excel</button>
            </form>
        @endif
        <a href="{{ url('/add-inquiry') }}" class="acco-btn acco-btn-primary"><i class="bi bi-plus-lg"></i>New inquiry</a>
    </x-slot>
</x-page-header>

<nav class="acco-chips chip-scroll" aria-label="Choose a status">
    <a href="{{ route('inquiries.byStatus') }}" class="acco-chip {{ $selectedStatus ? '' : 'active' }}">All <small>{{ number_format($counts->sum()) }}</small></a>
    @foreach(InquiryStatus::all() as $s)
        <a href="{{ route('inquiries.byStatus', ['status' => $s]) }}" class="acco-chip {{ $selectedStatus === $s ? 'active' : '' }}" @if($selectedStatus === $s) aria-current="true" @endif>
            <span class="chip-dot" style="background: {{ InquiryStatus::color($s) }}"></span>{{ $s }} <small>{{ number_format($counts[$s] ?? 0) }}</small>
        </a>
    @endforeach
</nav>

@include('partials.inquiry-list', ['data' => $data, 'emptyTitle' => 'No inquiries with this status', 'emptyText' => 'When an inquiry moves to ' . ($selectedStatus ?: 'a status') . ', it will show here.'])
@endsection
