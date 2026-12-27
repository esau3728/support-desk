<x-layout :title="$filters->title()" :crumbs="['Dashboard' => route('dashboard')]">
    <div class="page-head">
        <div>
            <h1>{{ $filters->title() }}</h1>
            <p class="lead">{{ trans_choice('{0} No tickets|{1} 1 ticket|[2,*] :count tickets', $tickets->total()) }}</p>
        </div>
        <a class="button" href="{{ route('tickets.create') }}">New ticket</a>
    </div>

    <x-panel class="flush">
        <form class="filters" method="get" action="{{ route('tickets.index') }}" role="search">
            <div class="search">
                <x-icon name="search" />
                <input type="search" name="q" value="{{ $filters->search }}" placeholder="Search subject or customer" aria-label="Search subject or customer">
            </div>
            <x-enum-select name="status" any="Any status" aria-label="Status" :options="\App\Enums\TicketStatus::cases()" :selected="$filters->status" />
            <x-enum-select name="priority" any="Any priority" aria-label="Priority" :options="\App\Enums\TicketPriority::cases()" :selected="$filters->priority" />
            <x-enum-select name="channel" any="Any channel" aria-label="Channel" :options="\App\Enums\TicketChannel::cases()" :selected="$filters->channel" />
            <button class="secondary">Filter</button>
            @if ($filters->toQuery()) <a class="clear" href="{{ route('tickets.index') }}">Clear</a> @endif
        </form>

        <x-ticket-list :tickets="$tickets" empty="No tickets match. Try another filter." />

        @if ($tickets->hasPages())
            <nav class="pager" aria-label="Pages">
                <span class="meta">{{ $tickets->firstItem() }}–{{ $tickets->lastItem() }} of {{ $tickets->total() }}</span>
                @if ($tickets->previousPageUrl()) <a href="{{ $tickets->previousPageUrl() }}" rel="prev">← Newer</a> @endif
                @if ($tickets->nextPageUrl()) <a href="{{ $tickets->nextPageUrl() }}" rel="next">Older →</a> @endif
            </nav>
        @endif
    </x-panel>
</x-layout>
