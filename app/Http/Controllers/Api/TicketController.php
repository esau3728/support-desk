<?php

namespace App\Http\Controllers\Api;

use App\Enums\TicketChannel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreTicketRequest;
use App\Http\Resources\TicketResource;
use App\Models\Ticket;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TicketController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return TicketResource::collection(Ticket::query()->latest('id')->paginate(20));
    }

    /** Responds with 201, because the resource wraps a model that was just created. */
    public function store(StoreTicketRequest $request): TicketResource
    {
        return new TicketResource(
            Ticket::create([...$request->validated(), 'channel' => TicketChannel::Api])
        );
    }
}
