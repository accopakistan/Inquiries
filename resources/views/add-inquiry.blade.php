{{-- filepath: resources/views/add-inquiry.blade.php --}}
@extends('layout.master')

@section('title', 'New inquiry')
@section('back', url('/inquiries'))

@section('content')
<x-page-header title="New inquiry" subtitle="Record a new client inquiry. Fields marked * are required." />

@include('partials.inquiry-form', ['projectType' => $projectType])
@endsection
