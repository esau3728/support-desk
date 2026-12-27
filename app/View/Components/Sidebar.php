<?php

namespace App\View\Components;

use App\Enums\TicketChannel;
use App\Enums\TicketStatus;
use App\Support\TicketFilters;
use App\Support\TicketStats;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\View\Component;

/** Grouped by task. Each list appears once, and what needs an answer carries a count. */
class Sidebar extends Component
{
    public function __construct(private readonly Request $request, private readonly TicketStats $stats) {}

    public function render(): View
    {
        return view('components.sidebar', ['groups' => $this->groups()]);
    }

    /** @return array<string, list<array{label: string, icon: string, url: string, count: int, current: bool}>> */
    private function groups(): array
    {
        $counts = $this->stats->counts();

        return [
            'To answer' => [
                $this->item('Open', 'open', new TicketFilters(status: TicketStatus::Open), $counts['open']),
                $this->item('High priority', 'urgent', TicketFilters::urgent(), $counts['urgent']),
            ],
            'Tickets' => [
                $this->item('All tickets', 'list', new TicketFilters),
                $this->item('Waiting', 'waiting', new TicketFilters(status: TicketStatus::Waiting)),
                $this->item('Resolved', 'resolved', new TicketFilters(status: TicketStatus::Resolved)),
            ],
            'Channels' => array_map(
                fn (TicketChannel $channel) => $this->item($channel->label(), $channel->value, new TicketFilters(channel: $channel)),
                TicketChannel::cases(),
            ),
        ];
    }

    /** @return array{label: string, icon: string, url: string, count: int, current: bool} */
    private function item(string $label, string $icon, TicketFilters $filters, int $count = 0): array
    {
        return [
            'label' => $label,
            'icon' => $icon,
            'url' => route('tickets.index', $filters->toQuery()),
            'count' => $count,
            'current' => $this->request->routeIs('tickets.index') && $filters == TicketFilters::fromRequest($this->request),
        ];
    }
}
