@use('App\Enums\TicketStatus')
@use('App\Support\TicketFilters')

<x-layout title="Dashboard">
    <div class="page-head">
        <div>
            <h1>Hello, {{ auth()->user()->name }}</h1>
            <p class="lead">{{ trans_choice('{0} Nothing is waiting for you.|{1} 1 ticket is waiting for your answer.|[2,*] :count tickets are waiting for your answer.', $counts['open']) }}</p>
        </div>
        <a class="button" href="{{ route('tickets.create') }}">New ticket</a>
    </div>

    <div class="stats">
        <x-stat-card :total="$counts['open']" title="Open" text="Waiting for your answer" icon="open" :filters="new TicketFilters(status: TicketStatus::Open)" />
        <x-stat-card :total="$counts['urgent']" title="High priority" text="Open, answer these first" icon="urgent" :filters="TicketFilters::urgent()" />
        <x-stat-card :total="$counts['waiting']" title="Waiting" text="Waiting for the customer" icon="waiting" :filters="new TicketFilters(status: TicketStatus::Waiting)" />
        <x-stat-card :total="$counts['resolved']" title="Resolved" text="Done, nothing to do" icon="resolved" :filters="new TicketFilters(status: TicketStatus::Resolved)" />
    </div>

    <div class="charts">
        <x-chart-days title="New tickets" :days="$perDay" />
        <x-chart-bars title="Channels" :description="'Where those '.$perDay->sum().' tickets came from'" :bars="$perChannel" />
    </div>

    <x-panel class="flush" title="Latest unresolved" description="Open or waiting for the customer">
        <x-ticket-list :tickets="$latest" empty="All tickets are resolved." />
    </x-panel>
</x-layout>
