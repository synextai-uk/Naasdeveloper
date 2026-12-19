{{ $heading }}

{{ $body }}

@if ($actionUrl)
{{ $actionLabel ?: 'Open' }}: {{ $actionUrl }}
@endif

{{ config('naas.address') }}
{{ config('naas.phone_display') }} · {{ config('naas.public_email') }}
