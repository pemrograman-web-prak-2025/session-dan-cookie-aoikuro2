@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto mt-10 bg-gray-800 p-6 rounded-lg shadow-lg">
    <div class="flex justify-between mb-4">
        <h1 class="text-2xl font-bold text-yellow-400">Movie List</h1>
        <a href="{{ route('movies.create') }}" class="bg-yellow-500 text-gray-900 px-4 py-2 rounded hover:bg-yellow-400">+ Add Movie</a>
    </div>

    @if(session('success'))
        <div class="bg-green-600 text-white text-sm p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full text-left text-gray-300 border-collapse">
        <thead>
            <tr class="border-b border-gray-700">
                <th class="py-2">Title</th>
                <th class="py-2">Genre</th>
                <th class="py-2">Year</th>
                <th class="py-2 text-right">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($movies as $movie)
                <tr class="border-b border-gray-700">
                    <td class="py-2">{{ $movie->title }}</td>
                    <td class="py-2">{{ $movie->genre }}</td>
                    <td class="py-2">{{ $movie->release_year }}</td>
                    <td class="py-2 text-right">
                        <a href="{{ route('movies.edit', $movie) }}" class="text-yellow-400 hover:underline">Edit</a>
                        <form action="{{ route('movies.destroy', $movie) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button class="text-red-500 hover:underline ml-2">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
