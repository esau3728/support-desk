@props(['title', 'days'])

@php
    // An even top value of at least 4 keeps every tick a whole number.
    $top = max(4, (int) ceil($days->max() / 2) * 2);
    $date = fn (string $day) => \Illuminate\Support\Carbon::parse($day);
@endphp

<x-panel :title="$title" :description="$days->sum().' in the last '.$days->count().' days'">
    <div class="chart" aria-hidden="true">
        <div class="chart-ticks"><span>{{ $top }}</span><span>{{ $top / 2 }}</span><span>0</span></div>
        <div class="chart-plot">
            @foreach ($days as $day => $total)
                <div class="chart-day">
                    {{-- Sizes are SVG attributes, because the security policy blocks inline styles. --}}
                    <svg><rect y="{{ 100 - $total / $top * 100 }}%" width="100%" height="100%" rx="4" /></svg>
                    <span class="chart-tip"><strong>{{ $total }}</strong> {{ $date($day)->format('M j') }}</span>
                    <span class="chart-label">{{ $date($day)->format('j') }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <details class="as-table">
        <summary>Show as table</summary>
        <table>
            <thead><tr><th>Day</th><th>{{ $title }}</th></tr></thead>
            <tbody>
                @foreach ($days as $day => $total)
                    <tr><td>{{ $date($day)->format('M j') }}</td><td>{{ $total }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </details>
</x-panel>
