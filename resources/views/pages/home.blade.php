@extends('layouts.master')

@section('title', 'CineVerse · Discover Cinema')

@section('content')
  <main class="flex-1 w-full max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <section class="relative mb-10 overflow-hidden rounded-2xl border border-white/10 bg-[#151e29] px-6 py-8 shadow-xl sm:px-10 sm:py-10">
      <div class="pointer-events-none absolute -right-20 -top-24 h-72 w-72 rounded-full bg-orange-500/10 blur-3xl"></div>
      <div class="relative max-w-2xl space-y-4">
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-orange-400">CineVerse · Film Archive</p>
        <h1 class="text-3xl font-black tracking-tight text-white sm:text-5xl">Explore Cinema &amp; Casts</h1>
        <p class="max-w-xl text-sm leading-6 text-slate-300 sm:text-base">
          Browse the collection, explore movie details, and discover the people behind each film.
        </p>
        <label for="add-movie-modal" class="inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-lg bg-orange-500 px-5 py-2.5 text-sm font-bold text-slate-950 shadow-lg shadow-orange-950/30 transition hover:bg-orange-400 focus-within:outline-none focus-within:ring-2 focus-within:ring-orange-300 focus-within:ring-offset-2 focus-within:ring-offset-[#151e29]">
          <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Add New Movie
        </label>
      </div>
    </section>

    <section class="mb-10 rounded-xl border border-white/10 bg-[#151e29]/80 p-4">
      <form action="home.html" method="GET" class="flex w-full flex-wrap gap-3">
        <label class="flex min-h-11 min-w-[200px] flex-1 items-center gap-3 rounded-lg border border-white/15 bg-[#101720] px-3 text-slate-400 focus-within:border-orange-400 focus-within:ring-2 focus-within:ring-orange-400/40">
          <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
          <input type="text" name="search" placeholder="Search movie title..." class="min-w-0 flex-1 bg-transparent text-sm text-white outline-none placeholder:text-slate-500" />
        </label>

        <select name="actor" class="min-h-11 min-w-[180px] rounded-lg border border-white/15 bg-[#101720] px-3 text-sm text-slate-200 outline-none focus-visible:ring-2 focus-visible:ring-orange-400">
          <option value="">All Actors</option>
          <option value="1">Leonardo DiCaprio</option>
          <option value="2">Cillian Murphy</option>
          <option value="3">Matthew McConaughey</option>
          <option value="4">Florence Pugh</option>
        </select>

        <button type="submit" class="min-h-11 rounded-lg bg-orange-500 px-5 text-sm font-bold text-slate-950 transition hover:bg-orange-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-300 focus-visible:ring-offset-2 focus-visible:ring-offset-[#151e29]">Filter</button>
        <a href="home.html" class="inline-flex min-h-11 items-center rounded-lg border border-white/15 px-5 text-sm font-semibold text-slate-200 transition hover:border-orange-400 hover:text-orange-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-300">Reset</a>
      </form>
    </section>

    <section aria-label="Movies">
      <div class="mb-5 flex items-end justify-between gap-4">
        <h2 class="text-sm font-extrabold uppercase tracking-[0.18em] text-orange-400 sm:text-base">Movies</h2>
        {{-- <p class="text-xs text-slate-400">{{ $movies->count() }} {{ \Illuminate\Support\Str::plural('film', $movies->count()) }}</p> --}}
      </div>
      <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 sm:gap-5 lg:grid-cols-4 xl:grid-cols-5">
    @foreach ($movies as $movie)
        @php($genres = is_array($movie->genres) ? $movie->genres : (json_decode($movie->genres ?? '[]', true) ?? []))
        <article class="group flex min-w-0 flex-col overflow-hidden rounded-xl border border-white/10 bg-[#151e29] shadow-md transition duration-200 hover:-translate-y-1 hover:border-orange-400/50 hover:shadow-xl hover:shadow-black/20">
          <a href="{{ route('movies.show', ['movie' => $movie->id]) }}" class="block overflow-hidden bg-[#202b37] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-orange-400" aria-label="View {{ $movie->title }}">
            @if ($movie->poster_image)
              <img src="{{ asset('storage/' . ltrim($movie->poster_image, '/')) }}" alt="{{ $movie->title }} poster" class="aspect-[2/3] w-full object-cover transition duration-500 group-hover:scale-[1.03]" loading="lazy" />
            @else
              <div class="flex aspect-[2/3] flex-col items-center justify-center gap-3 bg-gradient-to-br from-[#202b37] to-[#111821] px-4 text-center text-slate-400" role="img" aria-label="Poster unavailable for {{ $movie->title }}">
                <svg class="h-10 w-10 text-orange-400/70" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 5.5A1.5 1.5 0 015.5 4h13A1.5 1.5 0 0120 5.5v13a1.5 1.5 0 01-1.5 1.5h-13A1.5 1.5 0 014 18.5v-13zM8 4v16m8-16v16M4 9h4m-4 6h4m8-6h4m-4 6h4" />
                </svg>
                <span class="text-sm font-semibold">{{ $movie->title }}</span>
              </div>
            @endif
          </a>

          <div class="flex flex-1 flex-col gap-2 p-3 sm:p-4">
            <h3 class="line-clamp-2 text-sm font-bold leading-snug text-white sm:text-base" title="{{ $movie->title }}">{{ $movie->title }}</h3>
            <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-slate-400">
              @if ($movie->year)
                <span>{{ $movie->year }}</span>
              @endif
              @if ($movie->director)
                <span class="hidden text-slate-600 sm:inline" aria-hidden="true">·</span>
                <span class="line-clamp-1">Dir. {{ $movie->director }}</span>
              @endif
            </div>
            @if (count($genres))
              <div class="mt-1 flex flex-wrap gap-1.5">
                @foreach ($genres as $genre)
                  <span class="rounded-full border border-white/10 px-2 py-0.5 text-[10px] text-slate-300">{{ is_object($genre) ? ($genre->name ?? '') : $genre }}</span>
                @endforeach
              </div>
            @endif
            @if ($movie->description)
              <p class="line-clamp-2 text-xs leading-5 text-slate-400">{{ $movie->description }}</p>
            @endif
            <a href="{{ route('movies.show', ['movie' => $movie->id]) }}" class="mt-auto inline-flex min-h-10 items-center justify-center rounded-lg border border-white/15 px-3 text-xs font-bold text-slate-100 transition hover:border-orange-400 hover:text-orange-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-400 sm:mt-2">View Movie</a>
          </div>
        </article>
    @endforeach
      </div>
    </section>

      <!-- Empty State (use in Blade )
      <div class="col-span-full py-16 text-center bg-base-200/50 rounded-2xl border border-dashed border-base-300">
        <span class="text-4xl">🍿</span>
        <h3 class="mt-3 text-lg font-bold">No movies found</h3>
        <p class="text-sm text-base-content/60 mt-1">Try adjusting your search criteria or add a new movie.</p>
      </div>
      -->
  </main>

  <!-- Add Movie Modal (DaisyUI Checkbox Modal - Zero JS) -->
  <input type="checkbox" id="add-movie-modal" class="modal-toggle" />
  <div class="modal" role="dialog">
    <div class="modal-box max-w-2xl border border-white/10 bg-[#151e29] text-white shadow-2xl">
      <h3 class="font-bold text-2xl mb-4">Add New Movie</h3>
      <form action="{{route('movies.store')}}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <fieldset class="fieldset">
            <legend class="fieldset-legend">Title *</legend>
            <input type="text" name="title" required class="input w-full" placeholder="e.g. Interstellar" />
          </fieldset>
          <fieldset class="fieldset">
            <legend class="fieldset-legend">Year *</legend>
            <input type="number" name="year" required min="1888" max="2100" class="input w-full" placeholder="e.g. 2014" />
          </fieldset>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <fieldset class="fieldset">
            <legend class="fieldset-legend">Director *</legend>
            <input type="text" name="director" required class="input w-full" placeholder="e.g. Christopher Nolan" />
          </fieldset>
          <fieldset class="fieldset">
            <legend class="fieldset-legend">Genres (comma-separated) *</legend>
            <input type="text" name="genres" required class="input w-full" placeholder="Sci-Fi, Adventure, Drama" />
          </fieldset>
        </div>

        <fieldset class="fieldset">
          <legend class="fieldset-legend">YouTube Trailer Link *</legend>
          <input type="url" name="trailer_link" required class="input w-full" placeholder="https://www.youtube.com/watch?v=..." />
        </fieldset>

        <fieldset class="fieldset">
          <legend class="fieldset-legend">Description *</legend>
          <textarea name="description" required rows="3" class="textarea w-full" placeholder="Short movie summary..."></textarea>
        </fieldset>

        <fieldset class="fieldset">
          <legend class="fieldset-legend">Cast / Actors</legend>
          <div class="flex flex-wrap gap-2 max-h-36 overflow-y-auto p-3 bg-base-300/50 rounded-lg border border-base-300">
            <label class="cursor-pointer flex items-center gap-2 bg-base-100 px-3 py-1.5 rounded-lg border border-base-300 hover:border-primary">
              <input type="checkbox" name="actors[]" value="1" class="checkbox checkbox-xs checkbox-primary" />
              <span class="text-xs">Leonardo DiCaprio</span>
            </label>
            <label class="cursor-pointer flex items-center gap-2 bg-base-100 px-3 py-1.5 rounded-lg border border-base-300 hover:border-primary">
              <input type="checkbox" name="actors[]" value="2" class="checkbox checkbox-xs checkbox-primary" />
              <span class="text-xs">Cillian Murphy</span>
            </label>
            <label class="cursor-pointer flex items-center gap-2 bg-base-100 px-3 py-1.5 rounded-lg border border-base-300 hover:border-primary">
              <input type="checkbox" name="actors[]" value="3" class="checkbox checkbox-xs checkbox-primary" />
              <span class="text-xs">Matthew McConaughey</span>
            </label>
            <label class="cursor-pointer flex items-center gap-2 bg-base-100 px-3 py-1.5 rounded-lg border border-base-300 hover:border-primary">
              <input type="checkbox" name="actors[]" value="4" class="checkbox checkbox-xs checkbox-primary" />
              <span class="text-xs">Florence Pugh</span>
            </label>
          </div>
        </fieldset>

        <fieldset class="fieldset">
          <legend class="fieldset-legend">Poster Image</legend>
          <input type="file" name="image" accept="image/*" class="file-input w-full" />
        </fieldset>

        <div class="modal-action">
          <label for="add-movie-modal" class="btn btn-ghost">Cancel</label>
          <button type="submit" class="btn border-0 bg-orange-500 text-slate-950 hover:bg-orange-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-300">Save Movie</button>
        </div>
      </form>
    </div>
    <label class="modal-backdrop" for="add-movie-modal">Close</label>
  </div>
@endsection
