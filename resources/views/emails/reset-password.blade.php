@extends('emails.layout')

@section('content')
    <h1 style="margin:0 0 16px;font-size:26px;font-weight:normal;color:#1c2b24;">Reset your admin password</h1>
    <p style="margin:0 0 16px;font-family:Arial,sans-serif;font-size:15px;line-height:1.7;color:#333;">Hello {{ $name }},</p>
    <p style="margin:0 0 24px;font-family:Arial,sans-serif;font-size:15px;line-height:1.7;color:#333;">
        We received a request to reset the password for the NAAS Developers website admin. Use the button below within {{ $minutes }} minutes. If you did not ask for this, you can ignore this email.
    </p>
    <p style="margin:0 0 24px;">
        <a href="{{ $url }}" style="display:inline-block;background:#1c2b24;color:#ffffff;text-decoration:none;padding:14px 22px;font-family:Arial,sans-serif;font-size:13px;letter-spacing:0.08em;">Reset password</a>
    </p>
    <p style="margin:0;font-family:Arial,sans-serif;font-size:12px;line-height:1.6;color:#6b6b6b;word-break:break-all;">
        If the button does not work, paste this link into your browser:<br>{{ $url }}
    </p>
@endsection
