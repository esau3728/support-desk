<?php

namespace App\Http\Controllers;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Support\TicketStats;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    private const CHART_DAYS = 14;

    public function __invoke(TicketStats $stats): View
    {
        return view('dashboard', [
            'counts' => $stats->counts(),
            'perDay' => $stats->perDay(self::CHART_DAYS),
            'perChannel' => $stats->perChannel(self::CHART_DAYS),
            'latest' => Ticket::query()
                ->whereNot('status', TicketStatus::Resolved)
                ->newestFirst()
                ->limit(5)
                ->get(),
        ]);
    }
}
