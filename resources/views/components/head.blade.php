@props(['title'])

@php
    // The file's own timestamp is its version, so browsers never keep an old copy after an update.
    $versioned = fn (string $path) => asset($path).'?v='.filemtime(public_path($path));
@endphp

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <link rel="icon" href="{{ $versioned('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ $versioned('css/app.css') }}">
    <script src="{{ $versioned('js/theme.js') }}"></script>
</head>
