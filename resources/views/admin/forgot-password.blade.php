@extends('admin.guest')

@section('title', 'Forgot password')

@section('content')
<div class="admin-card">
    <h2 class="text-2xl font-semibold text-ink">Forgot password</h2>
    <p class="mt-2 text-sm text-muted">Enter the admin email. If it is registered, we will send a reset link.</p>
    <form method="post" action="{{ route('admin.password.email') }}" class="mt-8 space-y-5">
        @csrf
        <div>
            <label class="admin-label" for="email">Email</label>
            <input class="admin-input" type="email" name="email" id="email" value="{{ old('email') }}" required>
            @error('email') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="admin-btn w-full">Send reset link</button>
        <a href="{{ route('admin.login') }}" class="block text-center text-sm text-accent-deep hover:underline">Back to sign in</a>
    </form>
</div>
@endsection
