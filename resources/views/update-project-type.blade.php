{{-- filepath: resources/views/update-project-type.blade.php --}}
@extends('layout.master')

@section('title', 'Rename category')
@section('back', url('/project-type'))

@section('content')
<x-page-header title="Rename category" :subtitle="'Currently “' . $data->title . '”. Every inquiry in it keeps the category.'" />

<div class="acco-card form-card">
    <form method="POST" action="{{ url('/update-projects-type') }}">
        @csrf
        <input type="hidden" name="id" value="{{ $data->id }}">
        <x-field label="Category name" for="name" name="title" :required="true">
            <input type="text" class="acco-input" id="name" name="title" value="{{ old('title', $data->title) }}" required autofocus>
        </x-field>
        <div class="form-actions">
            <button type="submit" class="acco-btn acco-btn-primary"><i class="bi bi-check-lg"></i>Save name</button>
            <a href="{{ url('/project-type') }}" class="acco-btn">Cancel</a>
        </div>
    </form>
</div>
@endsection
