<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie ;

class MovieController extends Controller
{
    public function show(Movie $movie)
    {
        $movie->load('actors','reviews.user');
        return view('pages.movie',['movie'=>$movie]) ;
    }


    public function index()
    {
        $movies = Movie::get();
        // dd($movies) ;
        return view('pages.home', ['movies' => $movies]);


    }


public function store(Request $request)
{

$data = $request->validate([
'title' => ['required', 'string', 'max:255'],
'year' => ['required', 'integer', 'between:1888,2100'],
'director' => ['required', 'string', 'max:255'],
'description' => ['nullable', 'string', 'max:2000'],
'trailer' => ['nullable', 'url'],
]);

$movie = new Movie;
$movie->title = $data['title'];
$movie->year = $data['year'];
$movie->director = $data['director'];
$movie->description = $data['description'] ?? null;
$movie->trailer = $data['trailer'] ?? null ;
$movie->save();

return redirect()->route('movies.show', ['movie' => $movie->id]);
}
}
