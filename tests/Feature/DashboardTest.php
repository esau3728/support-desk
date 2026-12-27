<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['name' => 'Sam Okafor']));
    }

    public function test_it_says_what_is_waiting_and_lists_unresolved_tickets(): void
    {
        $open = Ticket::factory()->create();
        Ticket::factory()->create(['priority' => 'high']);
        $resolved = Ticket::factory()->resolved()->create();

        $this->get('/')
            ->assertOk()
            ->assertSee('Hello, Sam Okafor')
            ->assertSee('2 tickets are waiting for your answer.')
            ->assertViewHas('counts', ['open' => 2, 'urgent' => 1, 'waiting' => 0, 'resolved' => 1])
            ->assertSee($open->subject)
            ->assertDontSee($resolved->subject);
    }

    public function test_the_charts_cover_the_last_14_days_including_quiet_ones(): void
    {
        Ticket::factory()->count(2)->create(['channel' => 'api']);
        Ticket::factory()->create(['created_at' => today()->subDays(13)]);
        Ticket::factory()->create(['created_at' => today()->subDays(14)]);

        $response = $this->get('/')->assertOk();

        $perDay = $response->viewData('perDay');
        $this->assertCount(14, $perDay);
        $this->assertSame([1, 0, 2], [$perDay->first(), $perDay->values()[1], $perDay->last()]);
        $this->assertSame(['API' => 2, 'Email' => 1, 'Telegram' => 0, 'Webhook' => 0], $response->viewData('perChannel')->all());
    }

    public function test_it_works_without_any_tickets(): void
    {
        $this->get('/')->assertOk()->assertSee('Nothing is waiting for you.')->assertSee('All tickets are resolved.');
    }
}
