@extends('layouts.master')

@section('title', 'CineVerse · Discover Cinema')

@section('content')
 <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-3xl sm:text-4xl font-black tracking-tight">Actors &amp; Cast</h1>
        <p class="text-sm text-base-content/60 mt-1">Discover legendary performers and upcoming stars.</p>
      </div>
      <label for="add-actor-modal" class="btn btn-primary gap-2 shadow-md">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Add Actor
      </label>
    </div>

    <!-- Search Bar -->
    <div class="bg-base-200/60 p-4 rounded-xl border border-base-300">
      <form action="actors.html" method="GET" class="flex flex-wrap gap-3">
        <label class="input flex-1 min-w-[200px]">
          <svg class="w-5 h-5 text-base-content/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
          <input type="text" name="search" placeholder="Search actor by name..." class="grow" />
        </label>
        <button type="submit" class="btn btn-primary">Search</button>
        <a href="actors.html" class="btn btn-ghost">Reset</a>
      </form>
    </div>

    <!-- Actors Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
      <!-- Actor Card 1 -->
      <div class="card bg-base-200 border border-base-300 shadow-md hover:shadow-xl hover:-translate-y-1 transition duration-300 overflow-hidden flex flex-col justify-between">
        <figure class="aspect-square bg-base-300 overflow-hidden">
          <img src="https://picsum.photos/seed/leo/400/400" alt="Leonardo DiCaprio" class="w-full h-full object-cover transition duration-500 hover:scale-105" loading="lazy" />
        </figure>
        <div class="card-body p-4 text-center">
          <h2 class="font-bold text-base truncate" title="Leonardo DiCaprio">Leonardo DiCaprio</h2>
          <p class="text-xs text-base-content/60">Born Nov 11, 1974</p>
          <div class="card-actions mt-3">
            <a href="actor.html" class="btn btn-outline btn-primary btn-sm w-full font-semibold">View Profile</a>
          </div>
        </div>
      </div>

      <!-- Actor Card 2 -->
      <div class="card bg-base-200 border border-base-300 shadow-md hover:shadow-xl hover:-translate-y-1 transition duration-300 overflow-hidden flex flex-col justify-between">
        <figure class="aspect-square bg-base-300 overflow-hidden">
          <img src="https://picsum.photos/seed/cillian/400/400" alt="Cillian Murphy" class="w-full h-full object-cover transition duration-500 hover:scale-105" loading="lazy" />
        </figure>
        <div class="card-body p-4 text-center">
          <h2 class="font-bold text-base truncate" title="Cillian Murphy">Cillian Murphy</h2>
          <p class="text-xs text-base-content/60">Born May 25, 1976</p>
          <div class="card-actions mt-3">
            <a href="actor.html" class="btn btn-outline btn-primary btn-sm w-full font-semibold">View Profile</a>
          </div>
        </div>
      </div>

      <!-- Actor Card 3 -->
      <div class="card bg-base-200 border border-base-300 shadow-md hover:shadow-xl hover:-translate-y-1 transition duration-300 overflow-hidden flex flex-col justify-between">
        <figure class="aspect-square bg-base-300 overflow-hidden">
          <img src="https://picsum.photos/seed/matthew/400/400" alt="Matthew McConaughey" class="w-full h-full object-cover transition duration-500 hover:scale-105" loading="lazy" />
        </figure>
        <div class="card-body p-4 text-center">
          <h2 class="font-bold text-base truncate" title="Matthew McConaughey">Matthew McConaughey</h2>
          <p class="text-xs text-base-content/60">Born Nov 4, 1969</p>
          <div class="card-actions mt-3">
            <a href="actor.html" class="btn btn-outline btn-primary btn-sm w-full font-semibold">View Profile</a>
          </div>
        </div>
      </div>

      <!-- Actor Card 4 -->
      <div class="card bg-base-200 border border-base-300 shadow-md hover:shadow-xl hover:-translate-y-1 transition duration-300 overflow-hidden flex flex-col justify-between">
        <figure class="aspect-square bg-base-300 overflow-hidden">
          <img src="https://picsum.photos/seed/florence/400/400" alt="Florence Pugh" class="w-full h-full object-cover transition duration-500 hover:scale-105" loading="lazy" />
        </figure>
        <div class="card-body p-4 text-center">
          <h2 class="font-bold text-base truncate" title="Florence Pugh">Florence Pugh</h2>
          <p class="text-xs text-base-content/60">Born Jan 3, 1996</p>
          <div class="card-actions mt-3">
            <a href="actor.html" class="btn btn-outline btn-primary btn-sm w-full font-semibold">View Profile</a>
          </div>
        </div>
      </div>

      <!-- Actor Card 5 -->
      <div class="card bg-base-200 border border-base-300 shadow-md hover:shadow-xl hover:-translate-y-1 transition duration-300 overflow-hidden flex flex-col justify-between">
        <figure class="aspect-square bg-base-300 overflow-hidden">
          <img src="https://picsum.photos/seed/tomhardy/400/400" alt="Tom Hardy" class="w-full h-full object-cover transition duration-500 hover:scale-105" loading="lazy" />
        </figure>
        <div class="card-body p-4 text-center">
          <h2 class="font-bold text-base truncate" title="Tom Hardy">Tom Hardy</h2>
          <p class="text-xs text-base-content/60">Born Sep 15, 1977</p>
          <div class="card-actions mt-3">
            <a href="actor.html" class="btn btn-outline btn-primary btn-sm w-full font-semibold">View Profile</a>
          </div>
        </div>
      </div>

      <!-- Empty State (use in Blade )
      <div class="col-span-full py-16 text-center bg-base-200/50 rounded-2xl border border-dashed border-base-300">
        <span class="text-4xl">🎭</span>
        <h3 class="mt-3 text-lg font-bold">No actors found</h3>
        <p class="text-sm text-base-content/60 mt-1">Try a different search term or add a new actor.</p>
      </div>
      -->
    </div>
  </main>

  <!-- Add Actor Modal (DaisyUI Checkbox Modal - Zero JS) -->
  <input type="checkbox" id="add-actor-modal" class="modal-toggle" />
  <div class="modal" role="dialog">
    <div class="modal-box bg-base-200 border border-base-300 shadow-2xl">
      <h3 class="font-bold text-2xl mb-4">Add New Actor</h3>
      <form action="#" method="POST" enctype="multipart/form-data" class="space-y-4">
        <fieldset class="fieldset">
          <legend class="fieldset-legend">Actor Name *</legend>
          <input type="text" name="name" required class="input w-full" placeholder="e.g. Cillian Murphy" />
        </fieldset>

        <fieldset class="fieldset">
          <legend class="fieldset-legend">Birthdate (optional)</legend>
          <input type="date" name="birthdate" class="input w-full" />
        </fieldset>

        <fieldset class="fieldset">
          <legend class="fieldset-legend">Photos (up to 5 images)</legend>
          <input type="file" name="images[]" multiple accept="image/*" class="file-input w-full" />
        </fieldset>

        <div class="modal-action">
          <label for="add-actor-modal" class="btn btn-ghost">Cancel</label>
          <button type="submit" class="btn btn-primary">Save Actor</button>
        </div>
      </form>
    </div>
    <label class="modal-backdrop" for="add-actor-modal">Close</label>
  </div>
</body>
</html>

@endsection

 