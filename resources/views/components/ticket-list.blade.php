@props(['tickets', 'empty'])

@if ($tickets->isEmpty())
    <p class="empty">{{ $empty }}</p>
@else
    <table class="tickets">
        <thead>
            <tr>
                <th>Ticket</th>
                <th class="wide">Customer</th>
                <th class="wide">Channel</th>
                <th class="wide">Opened</th>
                <th class="wide">Priority</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tickets as $ticket)
                <tr>
                    <td>
                        <a href="{{ route('tickets.show', $ticket) }}">{{ $ticket->subject }}</a>
                        <p class="meta narrow-only">{{ $ticket->customer_name }} · {{ $ticket->created_at->diffForHumans() }}</p>
                    </td>
                    <td class="wide">{{ $ticket->customer_name }}</td>
                    <td class="wide muted">{{ $ticket->channel->label() }}</td>
                    <td class="wide muted">{{ $ticket->created_at->diffForHumans() }}</td>
                    <td class="wide"><x-badge :value="$ticket->priority" /></td>
                    <td><x-badge :value="$ticket->status" /></td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
