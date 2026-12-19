<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AdminNotice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function edit(): View
    {
        return view('admin.account', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:60', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
        ]);

        $user->update($data);

        return back()->with('success', 'Account details saved.');
    }

    public function updateEmail(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'email' => ['required', 'email', 'max:180', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password' => ['required', 'current_password'],
        ]);

        if (strcasecmp($data['email'], $user->email) === 0) {
            return back()->with('success', 'That is already your login email.');
        }

        $token = Str::random(40);
        $user->forceFill([
            'pending_email' => $data['email'],
            'pending_email_token' => hash('sha256', $token),
        ])->save();

        $url = route('admin.account.confirm-email', ['token' => $token]);

        Mail::to($data['email'])->send(new AdminNotice(
            'Confirm your new NAAS Admin email',
            'Confirm your new email',
            'Confirm this address to use it as your NAAS Developers admin login email.',
            $url,
            'Confirm email'
        ));

        return back()->with('success', 'Check the new inbox to confirm the email change.');
    }

    public function confirmEmail(Request $request, string $token): RedirectResponse
    {
        $user = $request->user();

        if (! $user->pending_email || ! hash_equals((string) $user->pending_email_token, hash('sha256', $token))) {
            return redirect()->route('admin.account.edit')->withErrors(['email' => 'This confirmation link is invalid.']);
        }

        $old = $user->email;
        $user->forceFill([
            'email' => $user->pending_email,
            'pending_email' => null,
            'pending_email_token' => null,
        ])->save();

        Mail::to($old)->send(new AdminNotice(
            'Your NAAS Admin email was changed',
            'Login email changed',
            'The login email for your NAAS Developers admin account is now '.$user->email.'.'
        ));

        return redirect()->route('admin.account.edit')->with('success', 'Login email updated.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(10)->mixedCase()->numbers()],
        ]);

        $user = $request->user();
        $user->update(['password' => $request->string('password')->toString()]);

        Mail::to($user->email)->send(new AdminNotice(
            'Your NAAS Admin password was changed',
            'Password updated',
            'The password for your NAAS Developers admin account was changed from the account page.'
        ));

        return back()->with('success', 'Password updated.');
    }

    public function logoutOthers(Request $request): RedirectResponse
    {
        $request->validate(['current_password' => ['required', 'current_password']]);

        Auth::logoutOtherDevices($request->string('current_password')->toString());

        return back()->with('success', 'Signed out of other devices.');
    }
}
