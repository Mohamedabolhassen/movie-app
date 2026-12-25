@extends('layouts.master')

@section('title', $movie->title.' · CineVerse')

@section('content')
@php
    $genres = is_array($movie->genres)
        ? $movie->genres
        : (json_decode($movie->genres ?? '[]', true) ?? []);
    $averageRating = $movie->reviews->avg('rate');
@endphp

<main class="mx-auto flex w-full max-w-6xl flex-1 flex-col gap-10 px-4 py-8 sm:px-6 lg:px-8">
    @if (session('success'))
        <div role="alert" class="alert alert-success">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" class="alert alert-error">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <nav aria-label="Breadcrumb" class="text-sm text-base-content/60">
        <ol class="flex items-center gap-2">
            <li><a href="{{ route('home') }}" class="hover:text-primary">Movies</a></li>
            <li aria-hidden="true">/</li>
            <li class="max-w-xs truncate font-semibold text-primary" aria-current="page">{{ $movie->title }}</li>
        </ol>
    </nav>

    <section class="grid grid-cols-1 items-start gap-8 md:grid-cols-[minmax(0,0.82fr)_minmax(0,1.18fr)] md:gap-10">
        <div class="mx-auto w-full max-w-sm overflow-hidden rounded-2xl border border-base-300 bg-base-200 shadow-2xl md:max-w-none">
            @if ($movie->poster_image)
                <img
                    src="{{ asset('storage/'.ltrim($movie->poster_image, '/')) }}"
                    alt="{{ $movie->title }} poster"
                    class="aspect-[2/3] w-full object-cover"
                />
            @else
                <div class="flex aspect-[2/3] flex-col items-center justify-center gap-4 bg-base-200 px-6 text-center text-base-content/60" role="img" aria-label="Poster unavailable for {{ $movie->title }}">
                    <svg class="h-14 w-14 text-primary/70" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 5.5A1.5 1.5 0 015.5 4h13A1.5 1.5 0 0120 5.5v13a1.5 1.5 0 01-1.5 1.5h-13A1.5 1.5 0 014 18.5v-13zM8 4v16m8-16v16M4 9h4m-4 6h4m8-6h4m-4 6h4"/>
                    </svg>
                    <span class="font-semibold">{{ $movie->title }}</span>
                    <span class="text-xs">Poster unavailable</span>
                </div>
            @endif
        </div>

        <div class="space-y-6">
            <div class="space-y-4">
                <div class="flex flex-wrap items-center gap-2">
                    @if ($movie->year)
                        <span class="badge badge-primary font-bold">{{ $movie->year }}</span>
                    @endif
                    @foreach ($genres as $genre)
                        <span class="badge badge-outline">{{ is_object($genre) ? ($genre->name ?? '') : $genre }}</span>
                    @endforeach
                </div>

                <h1 class="text-3xl font-black tracking-tight sm:text-5xl">{{ $movie->title }}</h1>

                @if ($movie->director)
                    <p class="text-base text-base-content/70">
                        Directed by <span class="font-semibold text-base-content">{{ $movie->director }}</span>
                    </p>
                @endif

                @if ($averageRating)
                    <p class="font-bold">
                        <span class="text-primary">★ {{ number_format($averageRating, 1) }}</span>
                        <span class="text-sm text-base-content/60">/ 10 · {{ $movie->reviews->avg('rate') }} {{ Str::plural('review', $movie->reviews->count()) }}</span>
                    </p>
                @else
                    <p class="text-sm text-base-content/60">No ratings yet</p>
                @endif
            </div>

            @if ($movie->description)
                <div>
                    <h2 class="mb-2 text-sm font-bold uppercase tracking-wider text-primary">Synopsis</h2>
                    <p class="leading-7 text-base-content/80">{{ $movie->description }}</p>
                </div>
            @endif

            @if ($movie->actors->isNotEmpty())
                <div>
                    <h2 class="mb-3 text-sm font-bold uppercase tracking-wider text-primary">Cast</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($movie->actors as $actor)
                            <a href="{{ route('actors.show', $actor) }}" class="badge badge-lg badge-outline hover:border-primary hover:text-primary">
                                {{ $actor->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($movie->trailer)
                <a href="{{ $movie->trailer }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                    Watch Trailer
                </a>
            @endif
        </div>
    </section>

    <section class="grid grid-cols-1 gap-8 lg:grid-cols-[minmax(0,1fr)_360px]">
        <div class="space-y-4">
            <h2 class="text-2xl font-black">Reviews</h2>

            @forelse ($movie->reviews as $review)
                <article class="rounded-2xl border border-base-300 bg-base-200 p-5">
                    <div class="mb-3 flex items-center justify-between gap-4">
                        <div>
                            <p class="font-bold">{{ $review->user->name ?? 'Anonymous' }}</p>
                            @if ($review->created_at)
                                <p class="text-xs text-base-content/50">{{ $review->created_at->diffForHumans() }}</p>
                            @endif
                        </div>
                        <span class="badge badge-primary font-black">★ {{ $review->rate }}/10</span>
                    </div>
                    @if ($review->body)
                        <p class="text-sm leading-6 text-base-content/75">{{ $review->body }}</p>
                    @endif
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-base-300 py-10 text-center">
                    <p class="font-bold">No reviews yet</p>
                    <p class="mt-1 text-sm text-base-content/60">Be the first to share your thoughts.</p>
                </div>
            @endforelse
        </div>

        <aside class="h-fit rounded-2xl border border-base-300 bg-base-200 p-5">
            <h2 class="mb-4 text-xl font-black">Write a Review</h2>
            @auth
                <form action="{{ route('review.movie', $movie) }}" method="POST" class="space-y-4">
                    @csrf
                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Rating (1-10)</legend>
                        <input type="range" name="rate" min="1" max="10" value="{{ old('rate', 8) }}" class="range range-primary" oninput="this.nextElementSibling.value = this.value" />
                        <output class="mt-2 block text-center text-sm font-bold">{{ old('rate', 8) }}/10</output>
                    </fieldset>
                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Comment</legend>
                        <textarea name="body" rows="4" class="textarea w-full" placeholder="What did you think?" minlength="5" maxlength="2000">{{ old('body') }}</textarea>
                    </fieldset>
                    <button type="submit" class="btn btn-primary w-full">Post Review</button>
                </form>
            @else
                <p class="mb-4 text-sm text-base-content/70">Sign in to rate this movie and add a review.</p>
                <a href="{{ route('login') }}" class="btn btn-primary w-full">Sign In</a>
            @endauth
        </aside>
    </section>
</main>
@endsection
