@extends('admin.layout')
@section('title', 'Account')
@section('content')
<h1 class="text-2xl font-semibold">Account</h1>
<p class="mt-1 text-sm text-muted">Last login: {{ optional($user->last_login_at)->format('Y-m-d H:i') ?: '—' }} {{ $user->last_login_ip }}</p>

<form method="post" action="{{ route('admin.account.profile') }}" class="admin-card mt-6 grid gap-4 sm:grid-cols-2">
    @csrf @method('PUT')
    <div><label class="admin-label">Name</label><input class="admin-input" name="name" value="{{ old('name', $user->name) }}" required></div>
    <div><label class="admin-label">Username</label><input class="admin-input" name="username" value="{{ old('username', $user->username) }}" required></div>
    <button class="admin-btn sm:col-span-2 w-fit">Save profile</button>
</form>

<form method="post" action="{{ route('admin.account.email') }}" class="admin-card mt-6 grid gap-4 sm:grid-cols-2">
    @csrf @method('PUT')
    <div class="sm:col-span-2"><label class="admin-label">Login email</label><input class="admin-input" type="email" name="email" value="{{ old('email', $user->email) }}" required></div>
    @if ($user->pending_email)<p class="sm:col-span-2 text-sm text-muted">Pending confirmation: {{ $user->pending_email }}</p>@endif
    <div class="sm:col-span-2"><label class="admin-label">Current password</label><input class="admin-input" type="password" name="current_password" required></div>
    <button class="admin-btn sm:col-span-2 w-fit">Change email</button>
</form>

<form method="post" action="{{ route('admin.account.password') }}" class="admin-card mt-6 grid gap-4">
    @csrf @method('PUT')
    <div><label class="admin-label">Current password</label><input class="admin-input" type="password" name="current_password" required></div>
    <div><label class="admin-label">New password</label><input class="admin-input" type="password" name="password" required></div>
    <div><label class="admin-label">Confirm password</label><input class="admin-input" type="password" name="password_confirmation" required></div>
    <button class="admin-btn w-fit">Update password</button>
</form>
@endsection
