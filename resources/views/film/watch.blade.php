@extends('layouts.app')

@section('content')
@php
    $title = $film['title'] ?? 'No Title';
@endphp

<h1 class="text-3xl font-bold mb-6">{{ $title }} - Trailer</h1>

@if($trailer)
    <div class="aspect-w-16 aspect-h-9 mb-4">
        <iframe src="https://www.youtube.com/embed/{{ $trailer['key'] }}" frameborder="0" allowfullscreen class="w-full h-full"></iframe>
    </div>
@else
    <p>Trailer not available.</p>
@endif

<a href="{{ route('film.detail', $film['id']) }}" class="inline-block bg-gray-300 text-gray-800 px-4 py-2 rounded hover:bg-gray-400">Back to Detail</a>
@endsection
