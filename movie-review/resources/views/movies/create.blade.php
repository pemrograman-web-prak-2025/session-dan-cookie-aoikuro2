@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto mt-10 bg-gray-800 p-6 rounded-lg shadow-lg">
    <h1 class="text-2xl font-bold text-yellow-400 mb-4">Add Movie</h1>

    <form method="POST" action="{{ route('movies.store') }}">
        @csrf
        <div class="mb-4">
            <label class="block mb-1">Title</label>
            <input type="text" name="title" class="w-full p-2 rounded bg-gray-900 border border-gray-700" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Genre</label>
            <input type="text" name="genre" class="w-full p-2 rounded bg-gray-900 border border-gray-700" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Release Year</label>
            <input type="number" name="release_year" class="w-full p-2 rounded bg-gray-900 border border-gray-700" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Description</label>
            <textarea name="description" class="w-full p-2 rounded bg-gray-900 border border-gray-700"></textarea>
        </div>

        <button class="bg-yellow-500 text-gray-900 font-semibold px-4 py-2 rounded hover:bg-yellow-400">Save</button>
        <a href="{{ route('movies.index') }}" class="ml-3 text-gray-400 hover:underline">Cancel</a>
    </form>
</div>
@endsection
