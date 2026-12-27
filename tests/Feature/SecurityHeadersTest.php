<?php

namespace Tests\Feature;

use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    public function test_every_response_has_security_headers(): void
    {
        foreach (['/login', '/api/tickets', '/no-such-page'] as $path) {
            $response = $this->get($path)
                ->assertHeader('X-Content-Type-Options', 'nosniff')
                ->assertHeader('X-Frame-Options', 'DENY');

            $this->assertStringContainsString("default-src 'self'", $response->headers->get('Content-Security-Policy'));
        }
    }

    public function test_error_pages_work_without_inline_styles(): void
    {
        // Laravel's own error pages use inline styles, which the security policy blocks.
        $this->get('/no-such-page')->assertNotFound()->assertSee('Page not found')->assertDontSee('<style', escape: false);
    }

    public function test_https_responses_tell_browsers_to_stay_on_https(): void
    {
        $this->get('http://localhost/login')->assertHeaderMissing('Strict-Transport-Security');
        $this->get('https://localhost/login')->assertHeader('Strict-Transport-Security', 'max-age=31536000');
    }
}
