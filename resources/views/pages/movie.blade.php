<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $movie->title }} · CineVerse</title>
  <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
  <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen flex flex-col bg-[#101720] text-slate-100">
  <!-- Navbar (Authenticated) -->
  <nav class="navbar sticky top-0 z-40 border-b border-white/10 bg-[#151e29]/95 px-4 backdrop-blur lg:px-8">
    <div class="navbar-start">
      <div class="dropdown lg:hidden">
        <div tabindex="0" role="button" class="btn btn-ghost btn-circle">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" />
          </svg>
        </div>
        <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-50 w-52 rounded-box border border-white/10 bg-[#151e29] p-2 shadow-2xl">
          <li><a href="{{ route('home') }}" class="font-medium transition hover:text-orange-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-400">Movies</a></li>
          <li><a href="{{ route('actors') }}" class="font-medium transition hover:text-orange-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-400">Actors</a></li>
          <li><a href="{{ route('my-reviews') }}" class="font-medium transition hover:text-orange-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-400">My Reviews</a></li>
        </ul>
      </div>
      <a href="{{ route('home') }}" class="group flex items-center gap-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-400">
        <span class="grid h-9 w-9 place-items-center rounded-xl bg-orange-500 font-black text-slate-950 shadow-md shadow-orange-950/30 transition group-hover:scale-105">
          🎬
        </span>
        <span class="font-black text-xl tracking-tight text-base-content">
          Cine<span class="text-orange-400">Verse</span>
        </span>
      </a>
    </div>

    <div class="navbar-center hidden lg:flex">
      <ul class="menu menu-horizontal px-1 gap-4">
        <li><a href="{{ route('home') }}" class="font-medium transition hover:text-orange-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-400">Movies</a></li>
        <li><a href="{{ route('actors') }}" class="font-medium transition hover:text-orange-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-400">Actors</a></li>
        <li><a href="{{ route('my-reviews') }}" class="font-medium transition hover:text-orange-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-400">My Reviews</a></li>
      </ul>
    </div>

    <div class="navbar-end">
      <div class="flex items-center gap-3">
        <div class="dropdown dropdown-end">
          <div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar avatar-placeholder border border-base-content/20">
            <div class="w-10 rounded-full bg-orange-500/15 font-bold text-orange-300">
              <span>JD</span>
            </div>
          </div>
          <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-50 w-52 rounded-box border border-white/10 bg-[#151e29] p-2 shadow-2xl">
            <li class="menu-title px-4 py-2 border-b border-base-300 mb-1">
              <span class="text-xs uppercase tracking-wider text-slate-400">Signed in as</span>
              <p class="truncate text-sm font-bold text-white">john_doe</p>
            </li>
            <li><a href="{{ route('home') }}" class="focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-400">Browse Movies</a></li>
            <li><a href="{{ route('actors') }}" class="focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-400">Browse Actors</a></li>
            <li><a href="{{ route('my-reviews') }}" class="focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-400">My Reviews</a></li>
            <div class="divider my-1"></div>
            <li>
              <form action="#" method="POST" class="p-0">
                <button type="submit" class="w-full flex items-center gap-2 px-3 py-1.5 text-error hover:bg-error/10 rounded-btn">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                  </svg>
                  Logout
                </button>
              </form>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </nav>

  <main class="mx-auto flex w-full max-w-6xl flex-1 flex-col gap-12 px-4 py-8 sm:px-6 lg:px-8">
    <section class="space-y-6">
      <div class="flex flex-wrap items-center justify-between gap-4">
        <nav aria-label="Breadcrumb" class="text-sm text-slate-400">
          <ol class="flex items-center gap-2">
            <li><a href="{{ route('home') }}" class="rounded-sm transition hover:text-orange-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-400">Movies</a></li>
            <li aria-hidden="true" class="text-slate-600">/</li>
            <li class="max-w-xs truncate font-semibold text-orange-300" aria-current="page">{{ $movie->title }}</li>
          </ol>
        </nav>
        <div class="flex items-center gap-2">
          <label for="edit-movie-modal" class="inline-flex min-h-10 cursor-pointer items-center rounded-lg border border-white/20 px-4 text-sm font-semibold text-slate-200 transition hover:border-orange-400 hover:text-orange-300 focus-within:outline-none focus-within:ring-2 focus-within:ring-orange-400">Edit Movie</label>
          <label for="delete-movie-modal" class="inline-flex min-h-10 cursor-pointer items-center rounded-lg border border-red-400/50 px-4 text-sm font-semibold text-red-300 transition hover:bg-red-400/10 focus-within:outline-none focus-within:ring-2 focus-within:ring-red-400">Delete Movie</label>
        </div>
      </div>

      @php($genres = is_array($movie->genres) ? $movie->genres : (json_decode($movie->genres ?? '[]', true) ?? []))
      <div class="grid grid-cols-1 items-start gap-8 md:grid-cols-[minmax(0,0.82fr)_minmax(0,1.18fr)] md:gap-10">
        <div class="mx-auto w-full max-w-sm overflow-hidden rounded-xl border border-white/10 bg-[#18222e] shadow-2xl shadow-black/30 md:max-w-none">
          @if ($movie->poster_image)
            <img src="{{ asset('storage/' . ltrim($movie->poster_image, '/')) }}" alt="{{ $movie->title }} poster" class="aspect-[2/3] w-full object-cover" />
          @else
            <div class="flex aspect-[2/3] flex-col items-center justify-center gap-4 bg-gradient-to-br from-[#202b37] to-[#111821] px-6 text-center text-slate-400" role="img" aria-label="Poster unavailable for {{ $movie->title }}">
              <svg class="h-14 w-14 text-orange-400/70" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 5.5A1.5 1.5 0 015.5 4h13A1.5 1.5 0 0120 5.5v13a1.5 1.5 0 01-1.5 1.5h-13A1.5 1.5 0 014 18.5v-13zM8 4v16m8-16v16M4 9h4m-4 6h4m8-6h4m-4 6h4" />
              </svg>
              <span class="font-semibold">{{ $movie->title }}</span>
              <span class="text-xs">Poster unavailable</span>
            </div>
          @endif
        </div>

        <div class="space-y-6 pt-1 md:pt-3">
          <div class="space-y-4">
            <div class="flex flex-wrap items-center gap-2">
              @if ($movie->year)
                <span class="rounded-full bg-orange-500/15 px-3 py-1 text-sm font-bold text-orange-300">{{ $movie->year }}</span>
              @endif
              @foreach ($genres as $genre)
                <span class="rounded-full border border-white/15 px-3 py-1 text-xs text-slate-300">{{ is_object($genre) ? ($genre->name ?? '') : $genre }}</span>
              @endforeach
            </div>
            <h1 class="text-3xl font-black tracking-tight text-white sm:text-5xl">{{ $movie->title }}</h1>
            @if ($movie->director)
              <p class="text-sm text-slate-300 sm:text-base">Directed by <span class="font-semibold text-white">{{ $movie->director }}</span></p>
            @endif
          </div>

          @if ($movie->description)
            <div class="rounded-xl border border-white/10 bg-[#151e29] p-5 sm:p-6">
              <h2 class="mb-3 text-xs font-bold uppercase tracking-[0.16em] text-orange-400">Overview</h2>
              <p class="text-sm leading-7 text-slate-300 sm:text-base">{{ $movie->description }}</p>
            </div>
          @endif
        </div>
      </div>
    </section>

    <!-- Trailer Section -->
    <section class="space-y-4">
      <h2 class="text-xl font-black text-orange-400 sm:text-2xl">Watch Trailer</h2>
      <div class="aspect-video w-full overflow-hidden rounded-xl border border-white/10 bg-black shadow-xl">
        <iframe
          class="w-full h-full"
          src="{{$movie->trailer}}" 
          title="Inception Trailer"
          allowfullscreen
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
        ></iframe>
      </div>
    </section>

    <!-- Cast Section -->
    <section class="space-y-5 border-t border-white/10 pt-8">
      <h2 class="text-xl font-black text-orange-400 sm:text-2xl">Featured Cast</h2>
      <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5">
        @forelse ($movie->actors as $actor)
          <a href="{{ route('actors.show', ['actor' => $actor->id]) }}" class="group rounded-xl border border-white/10 bg-[#151e29] p-3 text-center shadow-sm transition hover:-translate-y-1 hover:border-orange-400/50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-400">
            <div class="mb-3 aspect-square overflow-hidden rounded-lg bg-[#202b37]">
              @if ($actor->image)
                <img src="{{ asset('storage/' . ltrim($actor->image, '/')) }}" alt="{{ $actor->name }}" class="h-full w-full object-cover" loading="lazy" />
              @else
                <div class="grid h-full w-full place-items-center text-3xl font-bold text-orange-300">{{ mb_substr($actor->name, 0, 1) }}</div>
              @endif
            </div>
            <p class="truncate text-sm font-bold text-white group-hover:text-orange-300">{{ $actor->name }}</p>
          </a>
        @empty
          <p class="col-span-full rounded-xl border border-dashed border-white/15 p-6 text-center text-sm text-slate-400">No cast added yet.</p>
        @endforelse
      </div>
    </section>

    <!-- Reviews Section -->
    <section class="space-y-6 border-t border-white/10 pt-8">
      <div class="flex items-center justify-between">
        <h2 class="text-xl font-black text-orange-400 sm:text-2xl">Community Reviews</h2>
        <span class="rounded-full border border-orange-400/30 bg-orange-500/10 px-3 py-1 text-xs font-bold text-orange-300">2 Reviews</span>
      </div>

      <!-- Add Review Form (Authenticated) -->
      <div class="rounded-xl border border-white/10 bg-[#151e29] p-5 shadow-md sm:p-6">
        <h3 class="font-bold text-lg mb-3">Add Your Review</h3>


        <form action="{{route('review.movie',$movie)}}" method="POST" class="space-y-4">
          @csrf 
          <fieldset class="fieldset">
            <legend class="fieldset-legend">Rating (0 - 10) *</legend>
            <input type="number" name="number" min="0" max="10" required class="input w-full" placeholder="e.g. 9" />
          </fieldset>
          <fieldset class="fieldset">
            <legend class="fieldset-legend">Comment (optional)</legend>
            <textarea name="comment" rows="3" class="textarea w-full" placeholder="What did you think of the film?"></textarea>
          </fieldset>
          <button type="submit" class="btn btn-sm border-0 bg-orange-500 text-slate-950 hover:bg-orange-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-300">Post Review</button>
        </form>

        
      </div>

      <!-- Reviews List -->
      <div class="space-y-4">
        <!-- Review 1 (Owned by current user) -->
        <div class="space-y-3 rounded-xl border border-white/10 bg-[#151e29] p-5 shadow-sm">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
              <div class="avatar avatar-placeholder">
                <div class="w-9 h-9 rounded-full bg-orange-500/15 text-xs font-bold text-orange-300">
                  <span>JD</span>
                </div>
              </div>
              <div>
                <p class="text-sm font-bold text-white">john_doe</p>
                <p class="text-xs text-slate-500">Oct 26, 2026</p>
              </div>
            </div>
            <div class="flex items-center gap-2">
              <span class="rounded-full border border-orange-400/30 bg-orange-500/10 px-3 py-2 text-sm font-black text-orange-300">★ 9/10</span>
              <label for="edit-review-modal" class="btn btn-ghost btn-xs">Edit</label>
              <label for="delete-review-modal" class="btn btn-ghost btn-xs text-error">Delete</label>
            </div>
          </div>
          <p class="pl-12 text-sm leading-relaxed text-slate-300">
            One of the best sci-fi movies ever made. Hans Zimmer's score and the layered dream architecture never get old.
          </p>
        </div>

        <!-- Review 2 (Another user) -->
        <div class="space-y-3 rounded-xl border border-white/10 bg-[#151e29] p-5 shadow-sm">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
              <div class="avatar avatar-placeholder">
                <div class="w-9 h-9 rounded-full bg-orange-500/15 text-xs font-bold text-orange-300">
                  <span>SA</span>
                </div>
              </div>
              <div>
                <p class="text-sm font-bold text-white">sarah_ahmed</p>
                <p class="text-xs text-slate-500">Oct 20, 2026</p>
              </div>
            </div>
            <div class="flex items-center gap-2">
              <span class="rounded-full border border-orange-400/30 bg-orange-500/10 px-3 py-2 text-sm font-black text-orange-300">★ 9/10</span>
            </div>
          </div>
          <p class="pl-12 text-sm leading-relaxed text-slate-300">
            Mind-bending plot with incredible practical effects. That spinning top ending still sparks debate.
          </p>
        </div>
      </div>
    </section>
  </main>

  <!-- Edit Movie Modal -->
  <input type="checkbox" id="edit-movie-modal" class="modal-toggle" />
  <div class="modal" role="dialog">
    <div class="modal-box max-w-2xl bg-base-200 border border-base-300 shadow-2xl">
      <h3 class="font-bold text-2xl mb-4">Edit Movie</h3>
      <form action="#" method="POST" enctype="multipart/form-data" class="space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <fieldset class="fieldset">
            <legend class="fieldset-legend">Title</legend>
            <input type="text" name="title" value="Inception" required class="input w-full" />
          </fieldset>
          <fieldset class="fieldset">
            <legend class="fieldset-legend">Year</legend>
            <input type="number" name="year" value="2010" required min="1888" max="2100" class="input w-full" />
          </fieldset>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <fieldset class="fieldset">
            <legend class="fieldset-legend">Director</legend>
            <input type="text" name="director" value="Christopher Nolan" required class="input w-full" />
          </fieldset>
          <fieldset class="fieldset">
            <legend class="fieldset-legend">Genres (comma-separated)</legend>
            <input type="text" name="genres" value="Action, Sci-Fi, Thriller" required class="input w-full" />
          </fieldset>
        </div>

        <fieldset class="fieldset">
          <legend class="fieldset-legend">YouTube Trailer Link</legend>
          <input type="url" name="trailer_link" value="https://www.youtube.com/watch?v=YoHD9XEInc0" required class="input w-full" />
        </fieldset>

        <fieldset class="fieldset">
          <legend class="fieldset-legend">Description</legend>
          <textarea name="description" required rows="3" class="textarea w-full">A thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea into the mind of a CEO.</textarea>
        </fieldset>

        <fieldset class="fieldset">
          <legend class="fieldset-legend">Cast / Actors</legend>
          <div class="flex flex-wrap gap-2 max-h-36 overflow-y-auto p-3 bg-base-300/50 rounded-lg border border-base-300">
            <label class="cursor-pointer flex items-center gap-2 bg-base-100 px-3 py-1.5 rounded-lg border border-base-300 hover:border-primary">
              <input type="checkbox" name="actors[]" value="1" checked class="checkbox checkbox-xs checkbox-primary" />
              <span class="text-xs">Leonardo DiCaprio</span>
            </label>
            <label class="cursor-pointer flex items-center gap-2 bg-base-100 px-3 py-1.5 rounded-lg border border-base-300 hover:border-primary">
              <input type="checkbox" name="actors[]" value="2" checked class="checkbox checkbox-xs checkbox-primary" />
              <span class="text-xs">Cillian Murphy</span>
            </label>
            <label class="cursor-pointer flex items-center gap-2 bg-base-100 px-3 py-1.5 rounded-lg border border-base-300 hover:border-primary">
              <input type="checkbox" name="actors[]" value="3" class="checkbox checkbox-xs checkbox-primary" />
              <span class="text-xs">Matthew McConaughey</span>
            </label>
          </div>
        </fieldset>

        <fieldset class="fieldset">
          <legend class="fieldset-legend">Poster Image (Leave empty to keep existing)</legend>
          <input type="file" name="image" accept="image/*" class="file-input w-full" />
        </fieldset>

        <div class="modal-action">
          <label for="edit-movie-modal" class="btn btn-ghost">Cancel</label>
          <button type="submit" class="btn btn-primary">Update Movie</button>
        </div>
      </form>
    </div>
    <label class="modal-backdrop" for="edit-movie-modal">Close</label>
  </div>

  <!-- Confirm Delete Movie Modal -->
  <input type="checkbox" id="delete-movie-modal" class="modal-toggle" />
  <div class="modal" role="dialog">
    <div class="modal-box bg-base-200 border border-base-300 shadow-2xl max-w-sm">
      <h3 class="font-bold text-lg text-error flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
        Delete Movie
      </h3>
      <p class="py-3 text-sm text-base-content/80">
        Are you sure you want to delete this movie? All associated reviews will also be removed.
      </p>
      <div class="modal-action">
        <label for="delete-movie-modal" class="btn btn-ghost btn-sm">Cancel</label>
        <form action="#" method="POST">
          <button type="submit" class="btn btn-error btn-sm">Delete</button>
        </form>
      </div>
    </div>
    <label class="modal-backdrop" for="delete-movie-modal">Close</label>
  </div>

  <!-- Edit Review Modal -->
  <input type="checkbox" id="edit-review-modal" class="modal-toggle" />
  <div class="modal" role="dialog">
    <div class="modal-box bg-base-200 border border-base-300 shadow-2xl">
      <h3 class="font-bold text-xl mb-4">Edit Review</h3>
      <form action="#" method="POST" class="space-y-4">
        <fieldset class="fieldset">
          <legend class="fieldset-legend">Rating (0 - 10)</legend>
          <input type="number" name="number" value="9" min="0" max="10" required class="input w-full" />
        </fieldset>
        <fieldset class="fieldset">
          <legend class="fieldset-legend">Comment (optional)</legend>
          <textarea name="comment" rows="3" class="textarea w-full">One of the best sci-fi movies ever made. Hans Zimmer's score and the layered dream architecture never get old.</textarea>
        </fieldset>
        <div class="modal-action">
          <label for="edit-review-modal" class="btn btn-ghost">Cancel</label>
          <button type="submit" class="btn btn-primary">Update Review</button>
        </div>
      </form>
    </div>
    <label class="modal-backdrop" for="edit-review-modal">Close</label>
  </div>

  <!-- Confirm Delete Review Modal -->
  <input type="checkbox" id="delete-review-modal" class="modal-toggle" />
  <div class="modal" role="dialog">
    <div class="modal-box bg-base-200 border border-base-300 shadow-2xl max-w-sm">
      <h3 class="font-bold text-lg text-error flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
        Delete Review
      </h3>
      <p class="py-3 text-sm text-base-content/80">
        Are you sure you want to delete this review? This action cannot be undone.
      </p>
      <div class="modal-action">
        <label for="delete-review-modal" class="btn btn-ghost btn-sm">Cancel</label>
        <form action="#" method="POST">
          <button type="submit" class="btn btn-error btn-sm">Delete</button>
        </form>
      </div>
    </div>
    <label class="modal-backdrop" for="delete-review-modal">Close</label>
  </div>
</body>
</html>
