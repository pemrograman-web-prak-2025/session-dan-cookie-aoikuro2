<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;

class MovieController extends Controller
{
    // List all movies
    public function index()
    {
        $movies = Movie::all();
        return view('movies.index', compact('movies'));
    }

    // Show create form
    public function create()
    {
        return view('movies.create');
    }

    // Store new movie
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'genre' => 'required|string|max:100',
            'release_year' => 'required|numeric|min:1900|max:' . date('Y'),
            'description' => 'nullable|string',
        ]);

        Movie::create($request->all());

        return redirect()->route('movies.index')->with('success', 'Movie added successfully!');
    }

    // Show edit form
    public function edit(Movie $movie)
    {
        return view('movies.edit', compact('movie'));
    }

    // Update existing movie
    public function update(Request $request, Movie $movie)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'genre' => 'required|string|max:100',
            'release_year' => 'required|numeric|min:1900|max:' . date('Y'),
            'description' => 'nullable|string',
        ]);

        $movie->update($request->all());

        return redirect()->route('movies.index')->with('success', 'Movie updated successfully!');
    }

    // Delete movie
    public function destroy(Movie $movie)
    {
        $movie->delete();

        return redirect()->route('movies.index')->with('success', 'Movie deleted!');
    }
}
