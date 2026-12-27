<?php

namespace App\Http\Controllers\Api;

use App\Enums\TicketChannel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\IncomingMessageRequest;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;

class IncomingMessageController extends Controller
{
    /**
     * Senders retry when they get no answer, so the same message can arrive twice.
     * The unique index on external_id makes sure it still creates only one ticket.
     */
    public function __invoke(IncomingMessageRequest $request): JsonResponse
    {
        $ticket = Ticket::firstOrCreate(
            ['external_id' => $request->validated('external_id')],
            [...$request->validated(), 'channel' => TicketChannel::Webhook],
        );

        return response()->json(['id' => $ticket->id], $ticket->wasRecentlyCreated ? 201 : 200);
    }
}
