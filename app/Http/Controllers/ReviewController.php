<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Movie;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        //
    }

    public function create()
    {
        //
    }

    public function store(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'rate' => ['required', 'integer', 'between:1,5'],
            'body' => ['nullable', 'string', 'min:5', 'max:2000'],
        ]);

        $review = $movie->reviews()->make($validated);
        $review->user_id = auth()->id();
        $review->save();

        return back()->with('success', 'Review posted.');
    }

    public function show(Review $review)
    {
        //
    }

    public function edit(Review $review)
    {
        //
    }

    public function update(Request $request, Review $review)
    {
        //
    }

    public function destroy(Review $review)
    {
        //
    }
}
