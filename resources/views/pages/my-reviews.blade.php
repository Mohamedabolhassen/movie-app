@extends('layouts.master')

@section('title', 'CineVerse · Discover Cinema')

@section('content')
 <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-black tracking-tight">My Reviews</h1>
        <p class="text-sm text-base-content/60 mt-1">Manage ratings and impressions you've submitted.</p>
      </div>
      <a href="home.html" class="btn btn-outline btn-sm">Browse Movies</a>
    </div>

    <div class="space-y-4">
      <!-- Review Item 1 -->
      <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 p-5 bg-base-200 border border-base-300 rounded-2xl shadow-sm">
        <div class="flex items-center gap-4">
          <a href="movie.html" class="w-16 h-24 rounded-xl overflow-hidden bg-base-300 shrink-0 border border-base-content/10">
            <img src="https://picsum.photos/seed/inception/200/300" alt="Inception" class="w-full h-full object-cover" />
          </a>
          <div class="space-y-1">
            <span class="badge badge-primary font-black px-2.5 py-1 text-xs">★ 9/10</span>
            <a href="movie.html" class="font-bold text-base hover:text-primary transition line-clamp-1 block">
              Inception <span class="text-xs text-base-content/60">(2010)</span>
            </a>
            <p class="text-xs text-base-content/70 line-clamp-2">
              One of the best sci-fi movies ever made. Hans Zimmer's score and the layered dream architecture never get old.
            </p>
            <p class="text-[11px] text-base-content/40">Reviewed on Oct 26, 2026</p>
          </div>
        </div>
        <div class="flex sm:flex-col gap-2 shrink-0 self-end sm:self-center">
          <label for="edit-review-modal" class="btn btn-outline btn-xs">Edit</label>
          <label for="delete-review-modal" class="btn btn-error btn-outline btn-xs">Delete</label>
        </div>
      </div>

      <!-- Review Item 2 -->
      <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 p-5 bg-base-200 border border-base-300 rounded-2xl shadow-sm">
        <div class="flex items-center gap-4">
          <a href="movie.html" class="w-16 h-24 rounded-xl overflow-hidden bg-base-300 shrink-0 border border-base-content/10">
            <img src="https://picsum.photos/seed/interstellar/200/300" alt="Interstellar" class="w-full h-full object-cover" />
          </a>
          <div class="space-y-1">
            <span class="badge badge-primary font-black px-2.5 py-1 text-xs">★ 10/10</span>
            <a href="movie.html" class="font-bold text-base hover:text-primary transition line-clamp-1 block">
              Interstellar <span class="text-xs text-base-content/60">(2014)</span>
            </a>
            <p class="text-xs text-base-content/70 line-clamp-2">
              Incredible visuals and emotional ending. A true cinematic masterpiece.
            </p>
            <p class="text-[11px] text-base-content/40">Reviewed on Oct 22, 2026</p>
          </div>
        </div>
        <div class="flex sm:flex-col gap-2 shrink-0 self-end sm:self-center">
          <label for="edit-review-modal" class="btn btn-outline btn-xs">Edit</label>
          <label for="delete-review-modal" class="btn btn-error btn-outline btn-xs">Delete</label>
        </div>
      </div>

      <!-- Empty State (use in Blade )
      <div class="py-16 text-center bg-base-200/50 rounded-2xl border border-dashed border-base-300">
        <span class="text-4xl">✍️</span>
        <h3 class="mt-3 text-lg font-bold">No reviews yet</h3>
        <p class="text-sm text-base-content/60 mt-1">Start reviewing movies to build your collection!</p>
        <a href="home.html" class="btn btn-primary btn-sm mt-4">Browse Movies</a>
      </div>
      -->
    </div>
  </main>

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
          <textarea name="comment" rows="3" class="textarea w-full">One of the best sci-fi movies ever made.</textarea>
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

@endsection
 