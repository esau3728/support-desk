<x-layout :title="'Ticket #'.$ticket->id" :crumbs="['All tickets' => route('tickets.index')]">
    <div class="page-head">
        <h1>{{ $ticket->subject }}</h1>
        <div class="badges">
            <x-badge :value="$ticket->priority" />
            <x-badge :value="$ticket->status" />
        </div>
    </div>

    <div class="ticket-layout">
        <x-panel title="Conversation">
            <x-message :author="$ticket->customer_name" :time="$ticket->created_at" :body="$ticket->body" />

            @foreach ($ticket->replies as $reply)
                <x-message :author="$reply->user->name" :time="$reply->created_at" :body="$reply->body" :variant="$reply->is_internal ? 'internal' : 'agent'" />
            @endforeach

            <form class="reply" method="post" action="{{ route('tickets.replies.store', $ticket) }}">
                @csrf
                <x-field name="body" label="Reply">
                    <textarea id="body" name="body" rows="4" maxlength="10000" required>{{ old('body') }}</textarea>
                </x-field>
                <div class="actions">
                    <button>Add reply</button>
                    <label class="check"><input type="checkbox" name="is_internal" value="1" @checked(old('is_internal'))> Internal note</label>
                </div>
            </form>
        </x-panel>

        <aside aria-label="Ticket details">
            <x-panel title="Manage">
                <form method="post" action="{{ route('tickets.update', $ticket) }}">
                    @csrf
                    @method('put')
                    <x-field name="status" label="Status">
                        <x-enum-select name="status" :options="\App\Enums\TicketStatus::cases()" :selected="$ticket->status" />
                    </x-field>
                    <x-field name="priority" label="Priority">
                        <x-enum-select name="priority" :options="\App\Enums\TicketPriority::cases()" :selected="$ticket->priority" />
                    </x-field>
                    <button class="secondary">Save changes</button>
                </form>
            </x-panel>

            <x-panel title="Details">
                <dl class="details">
                    <dt>Customer</dt>
                    <dd>{{ $ticket->customer_name }}</dd>
                    @if ($ticket->customer_email)
                        <dt>Email</dt>
                        <dd>{{ $ticket->customer_email }}</dd>
                    @endif
                    <dt>Channel</dt>
                    <dd>{{ $ticket->channel->label() }}</dd>
                    <dt>Opened</dt>
                    <dd>{{ $ticket->created_at->toFormattedDateString() }}</dd>
                    @if ($ticket->resolved_at)
                        <dt>Resolved</dt>
                        <dd>{{ $ticket->resolved_at->toFormattedDateString() }}</dd>
                    @endif
                </dl>
            </x-panel>
        </aside>
    </div>
</x-layout>
