<?php

namespace Tests\Feature;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Reply;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketTest extends TestCase
{
    use RefreshDatabase;

    private User $agent;

    protected function setUp(): void
    {
        parent::setUp();

        $this->agent = User::factory()->create();
        $this->actingAs($this->agent);
    }

    public function test_an_agent_can_create_a_ticket(): void
    {
        $this->get('/tickets/create')->assertOk();

        $response = $this->post('/tickets', [
            'customer_name' => 'Demo Customer',
            'subject' => 'Help',
            'body' => 'Something broke.',
            'channel' => 'telegram',
            'priority' => 'high',
        ]);

        $ticket = Ticket::sole();
        $response->assertRedirect("/tickets/{$ticket->id}");
        $this->assertSame(TicketPriority::High, $ticket->priority);
        $this->assertSame(TicketStatus::Open, $ticket->status);
    }

    public function test_invalid_tickets_are_rejected(): void
    {
        $this->post('/tickets', ['customer_email' => 'not-an-email', 'channel' => 'fax', 'priority' => 'urgent'])
            ->assertSessionHasErrors(['customer_name', 'customer_email', 'subject', 'body', 'channel', 'priority']);

        $this->assertDatabaseEmpty('tickets');
    }

    public function test_resolved_at_follows_the_status(): void
    {
        $ticket = Ticket::factory()->create();

        $this->put("/tickets/{$ticket->id}", ['status' => 'resolved', 'priority' => 'low'])->assertRedirect();
        $this->assertNotNull($ticket->refresh()->resolved_at);

        $this->put("/tickets/{$ticket->id}", ['status' => 'open', 'priority' => 'low'])->assertRedirect();
        $this->assertNull($ticket->refresh()->resolved_at);
    }

    public function test_an_agent_can_reply_and_leave_internal_notes(): void
    {
        $ticket = Ticket::factory()->create();

        $this->post("/tickets/{$ticket->id}/replies", ['body' => 'We are on it.']);
        $this->post("/tickets/{$ticket->id}/replies", ['body' => 'Known bug.', 'is_internal' => '1']);

        $this->assertSame([false, true], $ticket->replies()->orderBy('id')->pluck('is_internal')->all());
        $this->assertSame($this->agent->id, $ticket->replies()->first()->user_id);
        $this->get("/tickets/{$ticket->id}")->assertOk()->assertSeeInOrder(['We are on it.', 'Internal note', 'Known bug.']);
    }

    public function test_html_from_customers_is_escaped(): void
    {
        $ticket = Ticket::factory()->create(['body' => '<script>alert(1)</script>']);

        $this->get("/tickets/{$ticket->id}")->assertDontSee('<script>', escape: false);
    }

    public function test_replies_stay_when_their_author_is_deleted(): void
    {
        $reply = Reply::factory()->create(['body' => 'Still here.']);
        $reply->user->delete();

        $this->get("/tickets/{$reply->ticket_id}")->assertSee('Former agent')->assertSee('Still here.');
    }
}
