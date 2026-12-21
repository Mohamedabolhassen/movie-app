<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reset Password · CineVerse</title>
  <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
  <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-base-100 text-base-content min-h-screen flex flex-col justify-between">
  <!-- Navbar (Guest) -->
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
      </ul>
    </div>

    <div class="navbar-end">
      <div class="flex items-center gap-2">
        <a href="login.html" class="btn btn-ghost btn-sm font-medium">Log in</a>
        <a href="register.html" class="btn btn-primary btn-sm font-semibold shadow-md">Sign up</a>
      </div>
    </div>
  </nav>

  <main class="flex-1 flex items-center justify-center p-4">
    <div class="card w-full max-w-md bg-base-200 border border-base-300 shadow-2xl p-6 sm:p-8">
      <div class="text-center space-y-2 mb-6">
        <span class="inline-grid h-12 w-12 place-items-center rounded-2xl bg-primary text-primary-content text-2xl font-black shadow-lg shadow-primary/30">
          🔑
        </span>
        <h1 class="text-3xl font-black tracking-tight">Reset Password</h1>
        <p class="text-xs text-base-content/60">
          Enter the 6-digit OTP and choose a new password.
        </p>
      </div>

      <!-- Info Alert (example flash message) -->
      <div role="alert" class="alert alert-info text-xs mb-4">
        <span>Verification OTP sent to your email (expires in 15 mins).</span>
      </div>

      <form action="#" method="POST" class="space-y-4">
        <fieldset class="fieldset">
          <legend class="fieldset-legend">Email Address</legend>
          <input type="email" name="email" value="you@domain.com" required readonly class="input w-full bg-base-300 cursor-not-allowed" />
        </fieldset>

        <fieldset class="fieldset">
          <legend class="fieldset-legend">6-Digit OTP</legend>
          <input type="text" name="otp" required maxlength="6" class="input w-full text-center tracking-widest font-mono text-lg font-bold" placeholder="123456" />
        </fieldset>

        <fieldset class="fieldset">
          <legend class="fieldset-legend">New Password</legend>
          <input type="password" name="new_password" required class="input w-full" placeholder="••••••••" />
        </fieldset>

        <fieldset class="fieldset">
          <legend class="fieldset-legend">Confirm New Password</legend>
          <input type="password" name="new_password_confirmation" required class="input w-full" placeholder="••••••••" />
        </fieldset>

        <button type="submit" class="btn btn-primary w-full mt-2 font-bold shadow-md">
          Reset Password
        </button>
      </form>

      <div class="divider text-xs text-base-content/40 my-6">OR</div>

      <p class="text-center text-xs text-base-content/70">
        Remember your password?
        <a href="login.html" class="font-bold text-primary hover:underline">Back to Sign in</a>
      </p>
    </div>
  </main>
</body>
</html>
