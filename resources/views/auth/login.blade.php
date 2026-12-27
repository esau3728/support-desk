<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<x-head :title="'Log in · '.config('app.name')" />
<body>
    <main class="centered">
        <x-logo />
        <h1>Every customer, answered.</h1>
        <p class="lead">Log in to {{ config('app.name') }} to see your team’s tickets.</p>

        <form class="login" method="post" action="{{ route('login') }}">
            @csrf
            <x-field name="email" label="Email">
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            </x-field>
            <x-field name="password" label="Password">
                <input id="password" type="password" name="password" autocomplete="current-password" required>
            </x-field>
            <button>Log in</button>
        </form>
    </main>
</body>
</html>
