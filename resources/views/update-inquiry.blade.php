{{-- filepath: resources/views/update-inquiry.blade.php --}}
@extends('layout.master')

@section('title', 'Edit · ' . $data->name)
@section('back', route('inquiry.view', $data->id))

@section('content')
<x-page-header title="Edit inquiry" :subtitle="$data->name . ' · #' . $data->id" />

@include('partials.inquiry-form', ['projectType' => $projectType, 'inquiry' => $data])
@endsection
