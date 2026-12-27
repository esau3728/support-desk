<?php

namespace Tests\Feature\Api;

use App\Models\Ticket;
use App\Models\User;
use DateTimeInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketApiTest extends TestCase
{
    use RefreshDatabase;

    private const TICKET = ['customer_name' => 'Demo Customer', 'subject' => 'Help', 'body' => 'Something broke.'];

    public function test_a_missing_wrong_or_expired_token_is_rejected(): void
    {
        $this->getJson('/api/tickets')->assertUnauthorized();
        $this->withToken('wrong')->getJson('/api/tickets')->assertUnauthorized();
        $this->withToken($this->token(['tickets:read'], now()->subMinute()))->getJson('/api/tickets')->assertUnauthorized();
    }

    public function test_a_browser_session_does_not_give_api_access(): void
    {
        $this->actingAs(User::factory()->create(), 'web')->getJson('/api/tickets')->assertUnauthorized();
    }

    public function test_a_read_token_can_list_but_not_create(): void
    {
        Ticket::factory()->create(['external_id' => 'private-1']);
        $this->withToken($this->token(['tickets:read']));

        $this->getJson('/api/tickets')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonMissingPath('data.0.external_id');
        $this->postJson('/api/tickets', self::TICKET)->assertForbidden();
        $this->assertDatabaseCount('tickets', 1);
    }

    public function test_a_write_token_can_create(): void
    {
        $this->withToken($this->token(['tickets:write']))
            ->postJson('/api/tickets', self::TICKET + ['channel' => 'email', 'status' => 'resolved'])
            ->assertCreated()
            ->assertJsonPath('data.channel', 'api')
            ->assertJsonPath('data.status', 'open');
    }

    public function test_errors_are_json_even_without_an_accept_header(): void
    {
        $this->withToken($this->token(['tickets:write']))
            ->post('/api/tickets')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['customer_name', 'subject', 'body']);
    }

    /** @param list<string> $abilities */
    private function token(array $abilities, ?DateTimeInterface $expiresAt = null): string
    {
        return User::factory()->create()->createToken('test', $abilities, $expiresAt)->plainTextToken;
    }
}
