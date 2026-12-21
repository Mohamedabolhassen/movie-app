@extends('layouts.master')

@section('title', 'CineVerse · Discover Cinema')

@section('content')
 <main class="flex-1 flex items-center justify-center p-4">
    <div class="card w-full max-w-md bg-base-200 border border-base-300 shadow-2xl p-6 sm:p-8">
      <div class="text-center space-y-2 mb-6">
        <span class="inline-grid h-12 w-12 place-items-center rounded-2xl bg-primary text-primary-content text-2xl font-black shadow-lg shadow-primary/30">
          🎬
        </span>
        <h1 class="text-3xl font-black tracking-tight">Welcome Back</h1>
        <p class="text-xs text-base-content/60">Enter your credentials to access your CineVerse account.</p>
      </div>

      <!-- Validation / Session Error Alert (use in Blade f)
      <div role="alert" class="alert alert-error text-xs mb-4">
        <span>Invalid email or password.</span>
      </div>
      -->
@if ($errors->any())
<div class="alert alert-error text-xs mb-4">{{ $errors->first() }}</div>
@endif
      <form action="{{ route('login.store') }}" method="POST" class="space-y-4">
        @csrf
        <fieldset class="fieldset">
          <legend class="fieldset-legend">Email Address</legend>
          <input type="email" name="email"   value="{{old('email')}}" class="input w-full" placeholder="you@domain.com" />
        </fieldset>

        <fieldset class="fieldset">
          <div class="flex justify-between items-center">
            <legend class="fieldset-legend">Password</legend>
            <a href="forgot-password.html" class="text-xs text-primary hover:underline">Forgot password?</a>
          </div>
          <input type="password" name="password"  class="input w-full" placeholder="••••••••" />
        </fieldset>

        <button type="submit" class="btn btn-primary w-full mt-2 font-bold shadow-md">
          Sign In
        </button>
      </form>

      <div class="divider text-xs text-base-content/40 my-6">OR</div>

      <p class="text-center text-xs text-base-content/70">
        Don't have an account?
        <a href="{{url('register')}}" class="font-bold text-primary hover:underline">Create an account</a>
      </p>
    </div>
  </main>
</body>
</html>

@endsection
 