@props(['name'])

<svg {{ $attributes->class('icon') }} viewBox="0 0 20 20" aria-hidden="true">
    @switch($name)
        @case('dashboard') <rect x="3" y="3" width="6" height="7.5" rx="1.5" /><rect x="11" y="3" width="6" height="4.5" rx="1.5" /><rect x="3" y="12.5" width="6" height="4.5" rx="1.5" /><rect x="11" y="9.5" width="6" height="7.5" rx="1.5" /> @break
        @case('open') <path d="M3 11.5 5.2 4.8a1.5 1.5 0 0 1 1.4-1h6.8a1.5 1.5 0 0 1 1.4 1L17 11.5V15a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 3 15v-3.5Zm0 0h4l1 2h4l1-2h4" /> @break
        @case('urgent') <path d="M5 17V3.5m0 .5h9.5l-2 3.5 2 3.5H5" /> @break
        @case('list') <path d="M7.5 5H17M7.5 10H17M7.5 15H17M3.5 5h.01M3.5 10h.01M3.5 15h.01" /> @break
        @case('waiting') <circle cx="10" cy="10" r="7" /><path d="M10 6v4.3l2.8 1.7" /> @break
        @case('resolved') <circle cx="10" cy="10" r="7" /><path d="m6.9 10.2 2.2 2.2 4.1-4.6" /> @break
        @case('email') <rect x="2.5" y="4.5" width="15" height="11" rx="2" /><path d="m3 6 7 5 7-5" /> @break
        @case('telegram') <path d="m17 3.5-14.5 6 4.8 1.9L9 16.5l2.6-3.3 3.6 2.6L17 3.5Zm0 0-9.7 7.9" /> @break
        @case('api') <path d="m6.5 6-4 4 4 4m7-8 4 4-4 4M11.5 4l-3 12" /> @break
        @case('webhook') <path d="M11 2.5 4.5 11.5H10l-1 6 6.5-9H10l1-6Z" /> @break
        @case('search') <circle cx="9" cy="9" r="5.5" /><path d="m13.2 13.2 3.8 3.8" /> @break
        @case('menu') <path d="M3 6h14M3 10h14M3 14h14" /> @break
        @case('chevron') <path d="m7.5 5 5 5-5 5" /> @break
        @case('theme') <circle cx="10" cy="10" r="7" /><path class="icon-solid" d="M10 3a7 7 0 0 1 0 14Z" /> @break
    @endswitch
</svg>
