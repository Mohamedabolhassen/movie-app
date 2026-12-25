@extends('layouts.master')

@section('title', 'CineVerse · My Reviews')

@section('content')
<main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-black tracking-tight">My Reviews</h1>
            <p class="text-sm text-base-content/60 mt-1">Manage ratings and impressions you've submitted.</p>
        </div>
        <a href="{{ route('home') }}" class="btn btn-outline btn-sm">Browse Movies</a>
    </div>

    <div class="space-y-4">
        @forelse ($reviews as $review)
            <!-- Review Item -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 p-5 bg-base-200 border border-base-300 rounded-2xl shadow-sm">
                <div class="flex items-center gap-4">
                    <a href="{{ route('movies.show', $review->movie) }}" class="w-16 h-24 rounded-xl overflow-hidden bg-base-300 shrink-0 border border-base-content/10">
                        <img
                            src="{{ $review->movie->poster ?? 'https://picsum.photos/seed/' . $review->movie->id . '/200/300' }}"
                            alt="{{ $review->movie->title }}"
                            class="w-full h-full object-cover"
                        />
                    </a>
                    <div class="space-y-1">
                        <span class="badge badge-primary font-black px-2.5 py-1 text-xs">
                            ★ {{ $review->rate }} / 5
                        </span>
                        <a href="{{ route('movies.show', $review->movie) }}" class="font-bold text-base hover:text-primary transition line-clamp-1 block">
                            {{ $review->movie->title }}
                            @if ($review->movie->release_year)
                                <span class="text-xs text-base-content/60">({{ $review->movie->release_year }})</span>
                            @endif
                        </a>
                        @if ($review->body)
                            <p class="text-xs text-base-content/70 line-clamp-2">
                                {{ $review->body }}
                            </p>
                        @endif
                        <p class="text-[11px] text-base-content/40">
                            Reviewed on {{ $review->created_at?->format('M d, Y') }}
                        </p>
                    </div>
                </div>

                <div class="flex sm:flex-col gap-2 shrink-0 self-end sm:self-center">
                    <label for="edit-review-modal-{{ $review->id }}" class="btn btn-outline btn-xs">Edit</label>
                    <label for="delete-review-modal-{{ $review->id }}" class="btn btn-error btn-outline btn-xs">Delete</label>
                </div>
            </div>

            <!-- Edit Review Modal for Review #{{ $review->id }} -->
            <input type="checkbox" id="edit-review-modal-{{ $review->id }}" class="modal-toggle" />
            <div class="modal" role="dialog">
                <div class="modal-box bg-base-200 border border-base-300 shadow-2xl">
                    <h3 class="font-bold text-xl mb-4">Edit Review</h3>
                    <form action="" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <fieldset class="fieldset">
                            <legend class="fieldset-legend">Rating (1 - 5)</legend>
                            <input
                                type="number"
                                name="rate"
                                value="{{ old('rate', $review->rate) }}"
                                min="1"
                                max="5"
                                required
                                class="input w-full"
                            />
                        </fieldset>
                        <fieldset class="fieldset">
                            <legend class="fieldset-legend">Comment (optional)</legend>
                            <textarea name="body" rows="3" class="textarea w-full">{{ old('body', $review->body) }}</textarea>
                        </fieldset>
                        <div class="modal-action">
                            <label for="edit-review-modal-{{ $review->id }}" class="btn btn-ghost">Cancel</label>
                            <button type="submit" class="btn btn-primary">Update Review</button>
                        </div>
                    </form>
                </div>
                <label class="modal-backdrop" for="edit-review-modal-{{ $review->id }}">Close</label>
            </div>

            <!-- Confirm Delete Review Modal for Review #{{ $review->id }} -->
            <input type="checkbox" id="delete-review-modal-{{ $review->id }}" class="modal-toggle" />
            <div class="modal" role="dialog">
                <div class="modal-box bg-base-200 border border-base-300 shadow-2xl max-w-sm">
                    <h3 class="font-bold text-lg text-error flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        Delete Review
                    </h3>
                    <p class="py-3 text-sm text-base-content/80">
                        Are you sure you want to delete your review for <strong>{{ $review->movie->title }}</strong>? This action cannot be undone.
                    </p>
                    <div class="modal-action">
                        <label for="delete-review-modal-{{ $review->id }}" class="btn btn-ghost btn-sm">Cancel</label>
                        <form action="" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-error btn-sm">Delete</button>
                        </form>
                    </div>
                </div>
                <label class="modal-backdrop" for="delete-review-modal-{{ $review->id }}">Close</label>
            </div>
        @empty
            <!-- Empty State -->
            <div class="py-16 text-center bg-base-200/50 rounded-2xl border border-dashed border-base-300">
                <span class="text-4xl">✍️</span>
                <h3 class="mt-3 text-lg font-bold">No reviews yet</h3>
                <p class="text-sm text-base-content/60 mt-1">لسه مفيش ريفيوهات. Start reviewing movies to build your collection!</p>
                <a href="{{ route('home') }}" class="btn btn-primary btn-sm mt-4">Browse Movies</a>
            </div>
        @endforelse
    </div>
</main>
@endsection
