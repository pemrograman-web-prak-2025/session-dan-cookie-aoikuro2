@extends('layouts.app')

@section('content')
<div class="bg-white shadow-lg rounded-lg overflow-hidden">
    <img src="{{ $movie->poster ? asset('storage/' . $movie->poster) : 'https://via.placeholder.com/800x400' }}" class="w-full h-80 object-cover">
    <div class="p-6">
        <h1 class="text-3xl font-bold">{{ $movie->title }}</h1>
        <p class="text-gray-600 mb-3">{{ $movie->genre }} • {{ $movie->release_year }}</p>
        <p class="text-gray-700">{{ $movie->description }}</p>
    </div>
</div>

<div class="mt-8">
    <h2 class="text-2xl font-semibold mb-4">Reviews</h2>

    @foreach ($movie->reviews as $review)
    <div class="bg-gray-50 p-4 mb-3 rounded border">
        <p class="font-semibold">{{ $review->user->name }} <span class="text-yellow-500">{{ $review->rating }}/10</span></p>
        <p class="text-gray-700 mt-1">{{ $review->comment }}</p>
    </div>
    @endforeach

    <h3 class="text-xl font-semibold mt-6 mb-2">Add Review</h3>
    <form action="{{ route('reviews.store') }}" method="POST">
        @csrf
        <input type="hidden" name="movie_id" value="{{ $movie->id }}">
        <label class="block mb-2">Rating (1–10)</label>
        <input type="number" name="rating" min="1" max="10" class="w-full border rounded px-3 py-2 mb-3">
        <label class="block mb-2">Comment</label>
        <textarea name="comment" rows="3" class="w-full border rounded px-3 py-2 mb-3"></textarea>
        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-500">Submit</button>
    </form>
</div>
@endsection
