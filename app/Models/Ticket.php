<?php

namespace App\Models;

use App\Enums\TicketChannel;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use Database\Factories\TicketFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property TicketChannel $channel
 * @property TicketPriority $priority
 * @property TicketStatus $status
 */
#[Fillable([
    'external_id', 'customer_name', 'customer_email', 'subject',
    'body', 'channel', 'priority', 'status',
])]
class Ticket extends Model
{
    /** @use HasFactory<TicketFactory> */
    use HasFactory;

    /** Mirrors the column defaults, so a new model is complete before it is reloaded. */
    protected $attributes = [
        'channel' => TicketChannel::Email->value,
        'priority' => TicketPriority::Normal->value,
        'status' => TicketStatus::Open->value,
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'channel' => TicketChannel::class,
            'priority' => TicketPriority::class,
            'status' => TicketStatus::class,
            'resolved_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // resolved_at always follows the status, whichever code path changes it.
        static::saving(function (Ticket $ticket): void {
            if ($ticket->isDirty('status')) {
                $ticket->resolved_at = $ticket->status === TicketStatus::Resolved ? now() : null;
            }
        });
    }

    /** @param Builder<Ticket> $query */
    #[Scope]
    protected function newestFirst(Builder $query): void
    {
        $query->latest()->latest('id');
    }

    /** @return HasMany<Reply, $this> */
    public function replies(): HasMany
    {
        return $this->hasMany(Reply::class);
    }
}
