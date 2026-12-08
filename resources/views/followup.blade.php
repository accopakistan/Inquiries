{{-- filepath: resources/views/followup.blade.php --}}
@extends('layout.master')

@section('title', 'Follow-ups · ' . $inquiry->name)
@section('back', route('inquiry.view', $inquiry->id))

@section('content')
<x-page-header title="Follow-up log" :subtitle="$inquiry->name . ' · #' . $inquiry->id . ' · ' . $followups->count() . ' ' . Str::plural('entry', $followups->count())">
    <x-slot name="actions">
        <a href="{{ route('inquiry.view', $inquiry->id) }}" class="acco-btn"><i class="bi bi-arrow-left"></i>Back to inquiry</a>
        <button type="button" class="acco-btn acco-btn-primary" data-sheet-open="followup-sheet"><i class="bi bi-plus-lg"></i>Add follow-up</button>
    </x-slot>
</x-page-header>

@if(session('success'))
    <div class="acco-flash" role="status"><i class="bi bi-check-circle-fill"></i>{{ session('success') }}</div>
@endif

<div class="acco-card narrow-card">
    @if($followups->isEmpty())
        <x-empty-state icon="bi-chat-square-dots" title="No follow-ups yet" text="Log your first call, message or meeting with {{ $inquiry->name }}.">
            <button type="button" class="acco-btn acco-btn-primary" data-sheet-open="followup-sheet"><i class="bi bi-plus-lg"></i>Add follow-up</button>
        </x-empty-state>
    @else
        @include('partials.followup-timeline', ['items' => $followups])
    @endif
</div>

<x-sheet id="followup-sheet" title="Add follow-up">
    @include('partials.followup-form', ['inquiry' => $inquiry])
</x-sheet>
@endsection

@if($errors->hasAny(['type_of_contact', 'followup_date', 'remarks']))
    @push('scripts')
        <script>window.ACCO && ACCO.openSheet('followup-sheet');</script>
    @endpush
@endif
