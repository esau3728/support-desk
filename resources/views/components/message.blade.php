@props(['author', 'time', 'body', 'variant' => 'customer'])

<article class="message message-{{ $variant }}">
    <x-avatar :name="$author" />
    <div class="bubble">
        <header>
            <strong>{{ $author }}</strong>
            @if ($variant === 'internal') <span class="badge badge-note">Internal note</span> @endif
            <time datetime="{{ $time->toIso8601String() }}">{{ $time->diffForHumans() }}</time>
        </header>
        <p>{{ $body }}</p>
    </div>
</article>
