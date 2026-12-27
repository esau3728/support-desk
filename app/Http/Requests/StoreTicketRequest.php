<?php

namespace App\Http\Requests;

use App\Enums\TicketChannel;
use Illuminate\Validation\Rule;

class StoreTicketRequest extends TicketRequest
{
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'channel' => ['required', Rule::enum(TicketChannel::class)],
        ];
    }
}
