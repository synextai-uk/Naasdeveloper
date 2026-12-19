@extends('admin.guest')

@section('title', 'Reset password')

@section('content')
<div class="admin-card">
    <h2 class="text-2xl font-semibold text-ink">Choose a new password</h2>
    <form method="post" action="{{ route('admin.password.update') }}" class="mt-8 space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div>
            <label class="admin-label" for="email">Email</label>
            <input class="admin-input" type="email" name="email" id="email" value="{{ old('email', $email) }}" required>
            @error('email') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="admin-label" for="password">New password</label>
            <div class="relative">
                <input class="admin-input pr-12" type="password" name="password" id="password" required>
                <button type="button" class="absolute inset-y-0 right-0 px-3 text-ink/50" data-password-toggle="password" aria-label="Show password">Show</button>
            </div>
            @error('password') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="admin-label" for="password_confirmation">Confirm password</label>
            <div class="relative">
                <input class="admin-input pr-12" type="password" name="password_confirmation" id="password_confirmation" required>
                <button type="button" class="absolute inset-y-0 right-0 px-3 text-ink/50" data-password-toggle="password_confirmation" aria-label="Show password">Show</button>
            </div>
        </div>
        <button type="submit" class="admin-btn w-full">Update password</button>
    </form>
</div>
@endsection
