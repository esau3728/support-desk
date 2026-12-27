@props(['title' => null, 'description' => null])

<section {{ $attributes->class('panel') }}>
    @if ($title)
        <header class="panel-head">
            <h2>{{ $title }}</h2>
            @if ($description) <p class="meta">{{ $description }}</p> @endif
        </header>
    @endif
    {{ $slot }}
</section>
