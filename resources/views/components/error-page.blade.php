@props(['title'])

{{-- Stands alone: the normal layout checks the login, which may be what is failing. --}}
<!doctype html>
<html lang="en">
<x-head :title="$title" />
<body>
    <main class="centered">
        <x-logo />
        <h1>{{ $title }}.</h1>
        <p class="lead">{{ $slot }}</p>
        <a class="button" href="{{ url('/') }}">Go to the dashboard</a>
    </main>
</body>
</html>
