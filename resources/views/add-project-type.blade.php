{{-- filepath: resources/views/add-project-type.blade.php --}}
@extends('layout.master')

@section('title', 'New category')
@section('back', url('/project-type'))

@section('content')
<x-page-header title="New category" subtitle="Categories sort inquiries and decide which quotation opens for them." />

<div class="acco-card form-card">
    <form method="POST" action="{{ url('/add-project-type') }}">
        @csrf
        <x-field label="Category name" for="name" name="title" :required="true" hint="A short, clear name such as Infrastructure or Renovation.">
            <input type="text" class="acco-input" id="name" name="title" value="{{ old('title') }}" placeholder="e.g. Infrastructure" required autofocus>
        </x-field>
        <div class="form-actions">
            <button type="submit" class="acco-btn acco-btn-primary"><i class="bi bi-check-lg"></i>Add category</button>
            <a href="{{ url('/project-type') }}" class="acco-btn">Cancel</a>
        </div>
    </form>
</div>
@endsection
