<footer class="border-t border-base-300 bg-base-200/80">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-sm text-base-content/60">
    <p>&copy; {{ date('Y') }} CineVerse. All rights reserved.</p>
    <div class="flex items-center gap-4">
      <a href="{{ url('/') }}" class="hover:text-primary transition">Movies</a>
      <a href="{{ url('/actors') }}" class="hover:text-primary transition">Actors</a>
      <a href="{{ url('/my-reviews') }}" class="hover:text-primary transition">My Reviews</a>
    </div>
  </div>
</footer>