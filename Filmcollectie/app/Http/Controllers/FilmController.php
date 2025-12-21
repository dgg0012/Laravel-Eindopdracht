<?php

namespace App\Http\Controllers;
use App\Models\Film;

use Illuminate\Http\Request;

class FilmController extends Controller
{
    public function index()
    {
        $films = Film::all();
        return view('films.index', compact('films'));
    }
    public function create()
    {
        return view('films.create');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'release_date' => 'nullable|date',
            'director' => 'nullable|string|max:255',
        ]);

        Film::create($validated);

        return redirect()->route('films.index')->with('success', 'Film created successfully.');
    }
    public function show(string $id)
    {
        $film = Film::findOrFail($id);
        return view('films.show', compact('film'));
    }
    public function edit(string $id)
    {
        $film = Film::findOrFail($id);
        return view('films.edit', compact('film'));
    }
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'release_date' => 'nullable|date',
            'director' => 'nullable|string|max:255',
        ]);

        $film = Film::findOrFail($id);
        $film->update($validated);

        return redirect()->route('films.index')->with('success', 'Film updated successfully.');
    }
    public function destroy(string $id)
    {
        $film = Film::findOrFail($id);
        $film->delete();

        return redirect()->route('films.index')->with('success', 'Film deleted successfully.');
    }
}
