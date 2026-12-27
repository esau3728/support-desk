{{-- A popover on phones, opened by the menu button in the top bar. Always visible on wide screens. --}}
<aside id="sidebar" class="sidebar" popover>
    <a class="brand" href="{{ route('dashboard') }}">
        <x-logo />
        <span>{{ config('app.name') }}</span>
    </a>

    <nav aria-label="Main">
        <a href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif>
            <x-icon name="dashboard" /> Dashboard
        </a>

        @foreach ($groups as $title => $items)
            <details open>
                <summary>{{ $title }} <x-icon name="chevron" /></summary>
                @foreach ($items as $item)
                    <a href="{{ $item['url'] }}" @if ($item['current']) aria-current="page" @endif>
                        <x-icon :name="$item['icon']" /> {{ $item['label'] }}
                        @if ($item['count']) <span class="count">{{ $item['count'] }}</span> @endif
                    </a>
                @endforeach
            </details>
        @endforeach
    </nav>
</aside>
