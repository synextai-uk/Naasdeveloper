@extends('admin.layout')

@section('title', 'Login')

@section('content')
<div class="mx-auto max-w-md border border-ink/10 bg-white p-8">
    <h1 class="font-display text-2xl font-bold">Admin login</h1>
    <form method="post" action="{{ route('admin.login') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label class="label-naas" for="email">Email</label>
            <input class="input-naas" type="email" name="email" id="email" value="{{ old('email') }}" required autofocus>
            @error('email') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label-naas" for="password">Password</label>
            <input class="input-naas" type="password" name="password" id="password" required>
        </div>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="remember" value="1"> Remember me
        </label>
        <button type="submit" class="btn-ink w-full">Sign in</button>
    </form>
</div>
@endsection
