@extends('emails.layout')

@section('content')
    <h1 style="margin:0 0 16px;font-size:26px;font-weight:normal;color:#1c2b24;">{{ $heading }}</h1>
    <p style="margin:0 0 24px;font-family:Arial,sans-serif;font-size:15px;line-height:1.7;color:#333;white-space:pre-line;">{{ $body }}</p>
    @if ($actionUrl)
        <p style="margin:0 0 24px;">
            <a href="{{ $actionUrl }}" style="display:inline-block;background:#1c2b24;color:#ffffff;text-decoration:none;padding:14px 22px;font-family:Arial,sans-serif;font-size:13px;letter-spacing:0.08em;">{{ $actionLabel ?: 'Open' }}</a>
        </p>
    @endif
@endsection
