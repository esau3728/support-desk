<?php

namespace App\Enums;

enum TicketStatus: string
{
    case Open = 'open';
    case Waiting = 'waiting';
    case Resolved = 'resolved';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
