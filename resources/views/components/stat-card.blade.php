@props(['total', 'title', 'text', 'icon', 'filters'])

<a class="panel stat" href="{{ route('tickets.index', $filters->toQuery()) }}">
    <span class="tile tile-{{ $icon }}"><x-icon :name="$icon" /></span>
    <strong>{{ $total }}</strong>
    <span class="stat-title">{{ $title }}</span>
    <span class="meta">{{ $text }}</span>
</a>
