<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class TicketListTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    #[TestWith(['status=resolved', 'Resolved tickets'])]
    #[TestWith(['priority=low', 'Filtered tickets'])]
    #[TestWith(['channel=telegram', 'Telegram tickets'])]
    #[TestWith(['q=export', 'Results for “export”'])]
    #[TestWith(['q=RIVERA', 'Results for “RIVERA”'])]
    #[TestWith(['q=tomas@example.com&channel=telegram', 'Results for “tomas@example.com”'])]
    public function test_the_list_can_be_narrowed_down(string $query, string $title): void
    {
        Ticket::factory()->create(['subject' => 'Something else']);
        Ticket::factory()->resolved()->create([
            'subject' => 'Export is empty',
            'customer_name' => 'Tomas Rivera',
            'customer_email' => 'tomas@example.com',
            'priority' => 'low',
            'channel' => 'telegram',
        ]);

        $this->get("/tickets?{$query}")
            ->assertOk()
            ->assertSee($title)
            ->assertSee('Export is empty')
            ->assertDontSee('Something else');
    }

    #[TestWith(['status=nonsense'])]
    #[TestWith(['status[]=open'])]
    #[TestWith(['q[]=x&priority=&channel=fax'])]
    public function test_unknown_filters_are_ignored(string $query): void
    {
        $ticket = Ticket::factory()->create();

        $this->get("/tickets?{$query}")->assertOk()->assertSee('All tickets')->assertSee($ticket->subject);
    }

    public function test_search_text_is_escaped(): void
    {
        $this->get('/tickets?q='.urlencode('"><script>alert(1)</script>'))
            ->assertOk()
            ->assertDontSee('<script>alert', escape: false);
    }

    public function test_pages_keep_the_filters(): void
    {
        Ticket::factory()->count(16)->create();

        $this->get('/tickets?status=open')
            ->assertSee('1–15 of 16')
            ->assertSee('status=open&amp;page=2', escape: false);
    }

    public function test_the_sidebar_marks_the_current_list_and_counts_what_needs_an_answer(): void
    {
        Ticket::factory()->count(2)->create();
        Ticket::factory()->create(['priority' => 'high']);
        Ticket::factory()->resolved()->create(['priority' => 'high']);

        $sidebar = str($this->get('/tickets?status=open&priority=high')->getContent())->between('<aside id="sidebar"', '</aside>');
        $links = $sidebar->matchAll('/<a href.*?<\/a>/s')->map(fn (string $link) => str(strip_tags($link))->squish()->toString());

        $this->assertContains('Open 3', $links);
        $this->assertContains('High priority 1', $links);
        $this->assertSame(1, $sidebar->substrCount('aria-current="page"'));
    }
}
