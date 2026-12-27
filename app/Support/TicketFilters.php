<?php

namespace App\Support;

use App\Enums\TicketChannel;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/** What the ticket list is narrowed down to. The sidebar links and the list share it. */
final readonly class TicketFilters
{
    public function __construct(
        public ?string $search = null,
        public ?TicketStatus $status = null,
        public ?TicketPriority $priority = null,
        public ?TicketChannel $channel = null,
    ) {}

    /** Anything that is not a known value (including ?status[]=x) means "no filter". */
    public static function fromRequest(Request $request): self
    {
        $text = function (string $key) use ($request): string {
            $value = $request->query($key);

            return is_string($value) ? trim($value) : '';
        };

        return new self(
            search: $text('q') === '' ? null : $text('q'),
            status: TicketStatus::tryFrom($text('status')),
            priority: TicketPriority::tryFrom($text('priority')),
            channel: TicketChannel::tryFrom($text('channel')),
        );
    }

    /** Open and high priority: the tickets to answer first. */
    public static function urgent(): self
    {
        return new self(status: TicketStatus::Open, priority: TicketPriority::High);
    }

    /**
     * @param  Builder<Ticket>  $query
     * @return Builder<Ticket>
     */
    public function apply(Builder $query): Builder
    {
        return $query
            ->when($this->status, fn ($query) => $query->where('status', $this->status))
            ->when($this->priority, fn ($query) => $query->where('priority', $this->priority))
            ->when($this->channel, fn ($query) => $query->where('channel', $this->channel))
            ->when($this->search, fn ($query) => $query->whereAny(
                ['subject', 'customer_name', 'customer_email'], 'like', "%{$this->search}%",
            ));
    }

    /** @return array<string, string> The query string that leads to the same list. */
    public function toQuery(): array
    {
        return array_filter([
            'q' => $this->search,
            'status' => $this->status?->value,
            'priority' => $this->priority?->value,
            'channel' => $this->channel?->value,
        ], fn (?string $value) => $value !== null);
    }

    public function title(): string
    {
        return match (true) {
            $this->toQuery() === [] => 'All tickets',
            $this->search !== null => "Results for “{$this->search}”",
            $this == self::urgent() => 'High priority',
            $this == new self(status: $this->status) => "{$this->status->label()} tickets",
            $this == new self(channel: $this->channel) => "{$this->channel->label()} tickets",
            default => 'Filtered tickets',
        };
    }
}
