@extends('layouts.master')

@section('content')
<h1>{{ $actor->name }}</h1>

<ul>
@forelse ($actor->movies as $movie)
<li><a href="{{ route('movies.show', ['movie' => $movie->id]) }}">{{ $movie->title }}</a></li>
@empty
<li>No movies added yet.</li>
@endforelse
</ul>
@endsection