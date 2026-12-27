@props(['title', 'crumbs' => []])

<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<x-head :title="$title.' · '.config('app.name')" />
<body class="app">
    <x-sidebar />

    <div class="workspace">
        <header class="topbar">
            <button class="icon-button menu-button" type="button" popovertarget="sidebar" aria-label="Open the menu">
                <x-icon name="menu" />
            </button>
            <nav class="crumbs" aria-label="Breadcrumb">
                @foreach ($crumbs as $label => $url)
                    <a href="{{ $url }}">{{ $label }}</a> <x-icon name="chevron" />
                @endforeach
                <span aria-current="page">{{ $title }}</span>
            </nav>
            <button class="icon-button" type="button" data-theme-toggle aria-label="Switch between light and dark">
                <x-icon name="theme" />
            </button>
            <span class="who">{{ auth()->user()->name }}</span>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button class="quiet">Log out</button>
            </form>
        </header>

        <main>
            @if (session('success'))
                <p class="notice" role="status">{{ session('success') }}</p>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>
</html>
