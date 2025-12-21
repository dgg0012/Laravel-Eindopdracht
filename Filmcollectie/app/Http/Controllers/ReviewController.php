<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Film;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with(['user', 'film'])->get();
        return view('reviews.index', compact('reviews'));
    }
    public function create()
    {
        $films = Film::all();
        return view('reviews.create', compact('films'));
    }
    public function store(Request $request)
    {
         $request->validate([
            'film_id' => 'required|exists:films,id',
            'rating' => 'required|integer|between:1,5',
            'comment' => 'required|string',
        ]);

        Review::create([
            'user_id' => Auth::id(),
            'film_id' => $request->film_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->route('reviews.index');
    }
    public function show(string $id)
    {
        //
    }
    public function edit(string $id)
    {
        $films = Film::all();
        return view('reviews.edit', compact('review', 'films'));
    }
    public function update(Request $request, string $id)
    {
         $request->validate([
            'film_id' => 'required|exists:films,id',
            'rating' => 'required|integer|between:1,5',
            'comment' => 'required|string',
        ]);

        $review = Review::findOrFail($id);
        $review->update($request->only('film_id', 'rating', 'comment'));

        return redirect()->route('reviews.index');
    }
    public function destroy(string $id)
    {
        $review = Review::findOrFail($id);
        $review->delete();
        return redirect()->route('reviews.index');
    }
}
