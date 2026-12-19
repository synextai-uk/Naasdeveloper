@extends('admin.guest')

@section('title', 'Sign in')

@section('content')
<div class="admin-card">
    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-accent-deep">Admin</p>
    <h2 class="mt-2 text-2xl font-semibold text-ink">Sign in</h2>
    <p class="mt-2 text-sm text-muted">Use your username or email to manage the website.</p>

    <form method="post" action="{{ route('admin.login') }}" class="mt-8 space-y-5">
        @csrf
        <div>
            <label class="admin-label" for="login">Username or email</label>
            <input class="admin-input" type="text" name="login" id="login" value="{{ old('login') }}" required autofocus autocomplete="username">
            @error('login') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
        </div>
        <div>
            <div class="flex items-center justify-between">
                <label class="admin-label" for="password">Password</label>
                <a href="{{ route('admin.password.request') }}" class="text-xs font-medium text-accent-deep hover:underline">Forgot password?</a>
            </div>
            <div class="relative">
                <input class="admin-input pr-12" type="password" name="password" id="password" required autocomplete="current-password">
                <button type="button" class="absolute inset-y-0 right-0 px-3 text-ink/50" data-password-toggle="password" aria-label="Show password" aria-pressed="false">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="h-5 w-5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3" stroke-width="1.6"/></svg>
                </button>
            </div>
            @error('password') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
        </div>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="remember" value="1" @checked(old('remember'))> Remember me
        </label>
        <button type="submit" class="admin-btn w-full">Sign in</button>
    </form>
</div>
@endsection
