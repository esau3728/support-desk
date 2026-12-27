<?php

namespace App\Enums;

enum TicketChannel: string
{
    case Email = 'email';
    case Telegram = 'telegram';
    case Api = 'api';
    case Webhook = 'webhook';

    public function label(): string
    {
        return match ($this) {
            self::Api => 'API',
            default => ucfirst($this->value),
        };
    }
}
