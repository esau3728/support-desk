<?php

namespace App\Support;

use App\Enums\TicketChannel;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use Illuminate\Support\Collection;

/** The numbers in the sidebar and on the dashboard. */
class TicketStats
{
    /**
     * Counted once per request, because the sidebar and the dashboard both need it.
     *
     * @return array{open: int, urgent: int, waiting: int, resolved: int}
     */
    public function counts(): array
    {
        return once(function (): array {
            $rows = Ticket::query()
                ->toBase()
                ->select('status', 'priority')
                ->selectRaw('count(*) as total')
                ->groupBy('status', 'priority')
                ->get();

            $open = $rows->where('status', TicketStatus::Open->value);

            return [
                'open' => (int) $open->sum('total'),
                'urgent' => (int) $open->where('priority', TicketPriority::High->value)->sum('total'),
                'waiting' => (int) $rows->where('status', TicketStatus::Waiting->value)->sum('total'),
                'resolved' => (int) $rows->where('status', TicketStatus::Resolved->value)->sum('total'),
            ];
        });
    }

    /** @return Collection<string, int> New tickets per day, oldest first, with a 0 for quiet days. */
    public function perDay(int $days): Collection
    {
        $totals = Ticket::query()
            ->toBase()
            ->selectRaw('date(created_at) as day, count(*) as total')
            ->where('created_at', '>=', today()->subDays($days - 1))
            ->groupBy('day')
            ->pluck('total', 'day');

        return collect(range($days - 1, 0))
            ->map(fn (int $daysAgo) => today()->subDays($daysAgo)->toDateString())
            ->mapWithKeys(fn (string $day) => [$day => (int) ($totals[$day] ?? 0)]);
    }

    /** @return Collection<string, int> New tickets per channel, by label, busiest first. */
    public function perChannel(int $days): Collection
    {
        $totals = Ticket::query()
            ->toBase()
            ->select('channel')
            ->selectRaw('count(*) as total')
            ->where('created_at', '>=', today()->subDays($days - 1))
            ->groupBy('channel')
            ->pluck('total', 'channel');

        return collect(TicketChannel::cases())
            ->mapWithKeys(fn (TicketChannel $channel) => [$channel->label() => (int) ($totals[$channel->value] ?? 0)])
            ->sortDesc();
    }
}
