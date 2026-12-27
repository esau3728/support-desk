@props(['title', 'description', 'bars'])

<x-panel :title="$title" :description="$description">
    {{-- Each bar starts left of its box, so only its right end shows rounded corners. --}}
    <dl class="bars">
        @foreach ($bars as $label => $total)
            <div>
                <dt>{{ $label }}</dt>
                <dd>
                    <svg aria-hidden="true"><rect x="{{ $total / max(1, $bars->max()) * 100 - 110 }}%" width="110%" height="100%" rx="4" /></svg>
                    <strong>{{ $total }}</strong>
                </dd>
            </div>
        @endforeach
    </dl>
</x-panel>
