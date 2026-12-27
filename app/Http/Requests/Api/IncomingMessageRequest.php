<?php

namespace App\Http\Requests\Api;

use App\Http\Requests\TicketRequest;

class IncomingMessageRequest extends TicketRequest
{
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'external_id' => ['required', 'string', 'max:190'],
        ];
    }
}
