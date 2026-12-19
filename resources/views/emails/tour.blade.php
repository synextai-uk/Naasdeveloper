@extends('emails.layout')

@section('content')
    <h1 style="margin:0 0 16px;font-size:26px;font-weight:normal;color:#1c2b24;">New tour request</h1>
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="font-family:Arial,sans-serif;font-size:14px;line-height:1.7;color:#333;">
        <tr><td style="padding:6px 0;color:#6b6b6b;width:140px;">Name</td><td>{{ $tour->name }}</td></tr>
        <tr><td style="padding:6px 0;color:#6b6b6b;">Phone</td><td>{{ $tour->phone }}</td></tr>
        <tr><td style="padding:6px 0;color:#6b6b6b;">Email</td><td>{{ $tour->email }}</td></tr>
        <tr><td style="padding:6px 0;color:#6b6b6b;">Tour type</td><td>{{ $tour->intentLabel() }}</td></tr>
        <tr><td style="padding:6px 0;color:#6b6b6b;">Preferred slot</td><td>{{ $tour->preferred_slot ?: '—' }}</td></tr>
        <tr><td style="padding:6px 0;color:#6b6b6b;">Attendees</td><td>{{ $tour->attendees ?: '—' }}</td></tr>
        <tr><td style="padding:6px 0;color:#6b6b6b;">Project type</td><td>{{ $tour->project_type ?: '—' }}</td></tr>
        <tr><td style="padding:6px 0;color:#6b6b6b;">Location</td><td>{{ $tour->location ?: '—' }}</td></tr>
        <tr><td style="padding:6px 0;color:#6b6b6b;">Plot size</td><td>{{ $tour->plot_size ?: '—' }}</td></tr>
        <tr><td style="padding:6px 0;color:#6b6b6b;">Service</td><td>{{ $tour->service ?: '—' }}</td></tr>
    </table>
    <p style="margin:20px 0 8px;font-family:Arial,sans-serif;font-size:12px;letter-spacing:0.12em;text-transform:uppercase;color:#6b6b6b;">Message</p>
    <p style="margin:0;font-family:Arial,sans-serif;font-size:15px;line-height:1.7;color:#333;white-space:pre-line;">{{ $tour->message ?: '—' }}</p>
@endsection
