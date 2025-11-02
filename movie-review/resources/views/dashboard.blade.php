@extends('layouts.app')

@section('content')
<div class="text-center py-10">
    <h1 class="text-3xl font-bold text-gray-800">Welcome, {{ auth()->user()->name }}!</h1>
    <p class="mt-4 text-gray-600">Explore movies, share your reviews, and save your favorites!</p>
    <a href="{{ route('movies.index') }}" class="mt-6 inline-block bg-yellow-500 text-white px-5 py-2 rounded-lg hover:bg-yellow-400">Start Exploring</a>
</div>
@endsection
