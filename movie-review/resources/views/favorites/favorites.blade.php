@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-semibold mb-6">Your Favorite Movies</h2>

@if ($favorites->isEmpty())
<p class="text-gray-600">You haven't added any favorite movies yet.</p>
@else
<div class="grid md:grid-cols-3 gap-6">
    @foreach ($favorites as $fav)
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <img src="{{ $fav->movie->poster ? asset('storage/' . $fav->movie->poster) : 'https://via.placeholder.com/400x600' }}" class="w-full h-64 object-cover">
        <div class="p-4">
            <h3 class="text-lg font-bold">{{ $fav->movie->title }}</h3>
            <p class="text-gray-600">{{ $fav->movie->genre }} • {{ $fav->movie->release_year }}</p>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
