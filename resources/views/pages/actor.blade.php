<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Leonardo DiCaprio · CineVerse</title>
  <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
  <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-base-100 text-base-content min-h-screen flex flex-col">
  <!-- Navbar (Authenticated) -->
  <nav class="navbar bg-base-200/95 backdrop-blur border-b border-base-300 sticky top-0 z-40 px-4 lg:px-8">
    <div class="navbar-start">
      <div class="dropdown lg:hidden">
        <div tabindex="0" role="button" class="btn btn-ghost btn-circle">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" />
          </svg>
        </div>
        <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-50 p-2 shadow-2xl bg-base-200 rounded-box w-52 border border-base-300">
          <li><a href="home.html" class="font-medium hover:text-primary transition">Movies</a></li>
          <li><a href="actors.html" class="font-medium hover:text-primary transition">Actors</a></li>
          <li><a href="my-reviews.html" class="font-medium hover:text-primary transition">My Reviews</a></li>
        </ul>
      </div>
      <a href="home.html" class="flex items-center gap-2 group">
        <span class="grid h-9 w-9 place-items-center rounded-xl bg-primary text-primary-content font-black shadow-md shadow-primary/30 group-hover:scale-105 transition">
          🎬
        </span>
        <span class="font-black text-xl tracking-tight text-base-content">
          Cine<span class="text-primary">Verse</span>
        </span>
      </a>
    </div>

    <div class="navbar-center hidden lg:flex">
      <ul class="menu menu-horizontal px-1 gap-4">
        <li><a href="home.html" class="font-medium hover:text-primary transition">Movies</a></li>
        <li><a href="actors.html" class="font-medium hover:text-primary transition">Actors</a></li>
        <li><a href="my-reviews.html" class="font-medium hover:text-primary transition">My Reviews</a></li>
      </ul>
    </div>

    <div class="navbar-end">
      <div class="flex items-center gap-3">
        <div class="dropdown dropdown-end">
          <div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar avatar-placeholder border border-base-content/20">
            <div class="w-10 rounded-full bg-primary/20 text-primary font-bold">
              <span>JD</span>
            </div>
          </div>
          <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-50 p-2 shadow-2xl bg-base-200 rounded-box w-52 border border-base-300">
            <li class="menu-title px-4 py-2 border-b border-base-300 mb-1">
              <span class="text-xs uppercase tracking-wider text-base-content/60">Signed in as</span>
              <p class="font-bold text-base-content text-sm truncate">john_doe</p>
            </li>
            <li><a href="home.html">Browse Movies</a></li>
            <li><a href="actors.html">Browse Actors</a></li>
            <li><a href="my-reviews.html">My Reviews</a></li>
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

  <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">
    <!-- Breadcrumbs & Actions -->
    <div class="flex flex-wrap items-center justify-between gap-4">
      <div class="breadcrumbs text-sm">
        <ul>
          <li><a href="actors.html">Actors</a></li>
          <li class="text-primary font-semibold truncate max-w-xs">Leonardo DiCaprio</li>
        </ul>
      </div>
      <div class="flex items-center gap-2">
        <label for="edit-actor-modal" class="btn btn-outline btn-sm">Edit Actor</label>
        <label for="delete-actor-modal" class="btn btn-error btn-outline btn-sm">Delete Actor</label>
      </div>
    </div>

    <!-- Actor Hero / Bio -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 bg-base-200 border border-base-300 rounded-3xl p-6 sm:p-8 shadow-xl">
      <!-- Photo Gallery (DaisyUI Carousel - Zero JS) -->
      <div class="space-y-4">
        <div class="carousel w-full aspect-square rounded-2xl overflow-hidden shadow-2xl bg-base-300">
          <div id="photo-1" class="carousel-item w-full">
            <img src="https://picsum.photos/seed/leo/500/500" alt="Leonardo DiCaprio Photo 1" class="w-full h-full object-cover" />
          </div>
          <div id="photo-2" class="carousel-item w-full">
            <img src="https://picsum.photos/seed/leo2/500/500" alt="Leonardo DiCaprio Photo 2" class="w-full h-full object-cover" />
          </div>
          <div id="photo-3" class="carousel-item w-full">
            <img src="https://picsum.photos/seed/leo3/500/500" alt="Leonardo DiCaprio Photo 3" class="w-full h-full object-cover" />
          </div>
        </div>
        <!-- Thumbnails -->
        <div class="flex gap-2 overflow-x-auto pb-1">
          <a href="#photo-1" class="w-14 h-14 rounded-lg overflow-hidden border-2 border-primary transition shrink-0">
            <img src="https://picsum.photos/seed/leo/100/100" alt="Thumbnail 1" class="w-full h-full object-cover" />
          </a>
          <a href="#photo-2" class="w-14 h-14 rounded-lg overflow-hidden border-2 border-base-300 hover:border-primary transition shrink-0">
            <img src="https://picsum.photos/seed/leo2/100/100" alt="Thumbnail 2" class="w-full h-full object-cover" />
          </a>
          <a href="#photo-3" class="w-14 h-14 rounded-lg overflow-hidden border-2 border-base-300 hover:border-primary transition shrink-0">
            <img src="https://picsum.photos/seed/leo3/100/100" alt="Thumbnail 3" class="w-full h-full object-cover" />
          </a>
        </div>
      </div>

      <!-- Info -->
      <div class="md:col-span-2 flex flex-col justify-between space-y-6">
        <div class="space-y-4">
          <span class="badge badge-primary font-semibold text-xs tracking-wider uppercase">Artist Profile</span>
          <h1 class="text-4xl sm:text-5xl font-black tracking-tight">Leonardo DiCaprio</h1>
          <div class="p-4 bg-base-300/50 rounded-2xl border border-base-300 space-y-2">
            <p class="text-xs font-semibold uppercase tracking-wider text-base-content/60">Personal Details</p>
            <p class="text-sm">
              <span class="text-base-content/60">Born:</span>
              <span class="font-medium text-base-content ml-2">Nov 11, 1974</span>
            </p>
          </div>
        </div>

        <div class="stats bg-base-300 border border-base-content/10 shadow">
          <div class="stat py-3 px-5">
            <div class="stat-title text-xs">Total Features</div>
            <div class="stat-value text-2xl text-primary font-black">2</div>
            <div class="stat-desc">Movies in database</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Filmography -->
    <div class="space-y-6">
      <h2 class="text-2xl font-black">Filmography</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <div class="card bg-base-200 border border-base-300 shadow-md hover:shadow-xl hover:-translate-y-1 transition duration-300 overflow-hidden flex flex-col justify-between">
          <figure class="aspect-[2/3] bg-base-300 overflow-hidden">
            <img src="https://picsum.photos/seed/inception/400/600" alt="Inception" class="w-full h-full object-cover" loading="lazy" />
          </figure>
          <div class="card-body p-4 flex flex-col justify-between">
            <div>
              <span class="badge badge-primary badge-sm font-bold mb-1">2010</span>
              <h3 class="font-bold text-base line-clamp-1" title="Inception">Inception</h3>
            </div>
            <div class="card-actions mt-3">
              <a href="movie.html" class="btn btn-outline btn-primary btn-sm w-full font-semibold">View Movie</a>
            </div>
          </div>
        </div>

        <div class="card bg-base-200 border border-base-300 shadow-md hover:shadow-xl hover:-translate-y-1 transition duration-300 overflow-hidden flex flex-col justify-between">
          <figure class="aspect-[2/3] bg-base-300 overflow-hidden">
            <img src="https://picsum.photos/seed/shutter/400/600" alt="Shutter Island" class="w-full h-full object-cover" loading="lazy" />
          </figure>
          <div class="card-body p-4 flex flex-col justify-between">
            <div>
              <span class="badge badge-primary badge-sm font-bold mb-1">2010</span>
              <h3 class="font-bold text-base line-clamp-1" title="Shutter Island">Shutter Island</h3>
            </div>
            <div class="card-actions mt-3">
              <a href="movie.html" class="btn btn-outline btn-primary btn-sm w-full font-semibold">View Movie</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- Edit Actor Modal -->
  <input type="checkbox" id="edit-actor-modal" class="modal-toggle" />
  <div class="modal" role="dialog">
    <div class="modal-box bg-base-200 border border-base-300 shadow-2xl">
      <h3 class="font-bold text-2xl mb-4">Edit Actor</h3>
      <form action="#" method="POST" enctype="multipart/form-data" class="space-y-4">
        <fieldset class="fieldset">
          <legend class="fieldset-legend">Name</legend>
          <input type="text" name="name" value="Leonardo DiCaprio" required class="input w-full" />
        </fieldset>
        <fieldset class="fieldset">
          <legend class="fieldset-legend">Birthdate</legend>
          <input type="date" name="birthdate" value="1974-11-11" class="input w-full" />
        </fieldset>
        <fieldset class="fieldset">
          <legend class="fieldset-legend">New Photos (Replaces current images)</legend>
          <input type="file" name="images[]" multiple accept="image/*" class="file-input w-full" />
        </fieldset>
        <div class="modal-action">
          <label for="edit-actor-modal" class="btn btn-ghost">Cancel</label>
          <button type="submit" class="btn btn-primary">Update Actor</button>
        </div>
      </form>
    </div>
    <label class="modal-backdrop" for="edit-actor-modal">Close</label>
  </div>

  <!-- Confirm Delete Actor Modal -->
  <input type="checkbox" id="delete-actor-modal" class="modal-toggle" />
  <div class="modal" role="dialog">
    <div class="modal-box bg-base-200 border border-base-300 shadow-2xl max-w-sm">
      <h3 class="font-bold text-lg text-error flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
        Delete Actor
      </h3>
      <p class="py-3 text-sm text-base-content/80">
        Are you sure you want to delete this actor? They will also be removed from any movies.
      </p>
      <div class="modal-action">
        <label for="delete-actor-modal" class="btn btn-ghost btn-sm">Cancel</label>
        <form action="#" method="POST">
          <button type="submit" class="btn btn-error btn-sm">Delete</button>
        </form>
      </div>
    </div>
    <label class="modal-backdrop" for="delete-actor-modal">Close</label>
  </div>
</body>
</html>
