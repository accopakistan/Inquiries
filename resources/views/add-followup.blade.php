{{-- filepath: resources/views/add-followup.blade.php --}}
@extends('layout.master')

@section('title', 'Add follow-up')
@section('back', route('inquiry.view', $inquiry->id))

@section('content')
<x-page-header title="Add follow-up" :subtitle="'For ' . $inquiry->name . ' · #' . $inquiry->id" />

<div class="acco-card form-card">
    @include('partials.followup-form', ['inquiry' => $inquiry, 'cancelUrl' => route('inquiry.view', $inquiry->id)])
</div>
@endsection
