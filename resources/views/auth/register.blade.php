@extends('layouts.master')

@section('title', 'CineVerse · Discover Cinema')

@section('content')

<main class="flex-1 flex items-center justify-center p-4 py-8">
    <div class="card w-full max-w-lg bg-base-200 border border-base-300 shadow-2xl p-6 sm:p-8">
      <div class="text-center space-y-2 mb-6">
        <span class="inline-grid h-12 w-12 place-items-center rounded-2xl bg-primary text-primary-content text-2xl font-black shadow-lg shadow-primary/30">
          🎬
        </span>
        <h1 class="text-3xl font-black tracking-tight">Create an Account</h1>
        <p class="text-xs text-base-content/60">Join our community to curate movies and share reviews.</p>
      </div>

      <!-- Validation / Session Error Alert (use in Blade )
      <div role="alert" class="alert alert-error text-xs mb-4">
        <span>Please fix the errors below.</span>
      </div>
      -->
      -->
@if ($errors->any())
<div class="alert alert-error text-xs mb-4">{{ $errors->first() }}</div>
@endif
@nostore
      <form action="{{ route('register.store') }}" method="POST">
        @csrf
        <fieldset class="fieldset">
          <legend class="fieldset-legend">Username *</legend>
          <input type="text" name="name" value="{{old('name')}}" required autocomplete="username" class="input w-full" placeholder="e.g. filmgeek" />
        </fieldset>

        <fieldset class="fieldset">
          <legend class="fieldset-legend">Email Address *</legend>
          <input type="email" name="email"   value="{{old('email')}}" required autocomplete="email" class="input w-full" placeholder="you@domain.com" />
        </fieldset>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <fieldset class="fieldset">
            <legend class="fieldset-legend">Password *</legend>
            <input type="password" name="password" required autocomplete="new-password" class="input w-full" placeholder="Min 8 chars" />
          </fieldset>

          <fieldset class="fieldset">
            <legend class="fieldset-legend">Confirm Password *</legend>
            <input type="password" name="password_confirmation" required autocomplete="new-password" class="input w-full" placeholder="Confirm password" />
          </fieldset>
        </div>

        <p class="text-[11px] text-base-content/50">
          Must contain at least 8 characters, with 1 uppercase, 1 lowercase, 1 digit, and 1 special character.
        </p>

        {{-- <fieldset class="fieldset">
          <legend class="fieldset-legend">Profile Picture (optional)</legend>
          <input type="file" name="image" accept="image/*" class="file-input w-full" />
        </fieldset> --}}

        <button type="submit" class="btn btn-primary w-full mt-4 font-bold shadow-md">
          Create Account
        </button>
      </form>

      <div class="divider text-xs text-base-content/40 my-6">OR</div>

      <p class="text-center text-xs text-base-content/70">
        Already registered?
        <a href="{{route('login')}}" class="font-bold text-primary hover:underline">Log in here</a>
      </p>
    </div>
  </main>
</body>
</html>

@endsection

  