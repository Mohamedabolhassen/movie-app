<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>404 Not Found · CineVerse</title>
  <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
  <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-base-100 text-base-content min-h-screen flex flex-col justify-between">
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

  <main class="flex-1 flex items-center justify-center p-4">
    <div class="text-center space-y-6 max-w-md">
      <div class="relative inline-block">
        <span class="text-8xl font-black text-primary/20 select-none">404</span>
        <span class="absolute inset-0 flex items-center justify-center text-3xl font-bold">Scene Missing</span>
      </div>
      <p class="text-sm text-base-content/60">
        The reel you're looking for seems to have been lost in the cutting room.
      </p>
      <a href="home.html" class="btn btn-primary font-bold shadow-md">
        Back to Cinema
      </a>
    </div>
  </main>
</body>
</html>
