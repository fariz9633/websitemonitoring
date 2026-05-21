<?php

namespace Tests\Unit;

use App\Mail\WebsiteDownAlert;
use App\Models\Client;
use App\Models\Website;
use Tests\TestCase;

class WebsiteDownAlertTest extends TestCase
{
    private function makeWebsite(string $url = 'https://example.com'): Website
    {
        $client        = new Client();
        $client->email = 'client@example.com';

        $website            = new Website();
        $website->url       = $url;
        $website->setRelation('client', $client);

        return $website;
    }

    /** @test */
    public function it_has_the_correct_subject(): void
    {
        $website  = $this->makeWebsite('https://example.com');
        $mailable = new WebsiteDownAlert($website);
        $mailable->build();

        $this->assertSame('https://example.com is down!', $mailable->subject);
    }

    /** @test */
    public function it_uses_the_correct_from_address(): void
    {
        config(['mail.from.address' => 'do-not-reply@example.com']);
        config(['mail.from.name'    => 'Uptime Monitor']);

        $website  = $this->makeWebsite();
        $mailable = new WebsiteDownAlert($website);
        $mailable->build();

        $this->assertSame('do-not-reply@example.com', $mailable->from[0]['address']);
    }

    /** @test */
    public function it_uses_the_website_down_view(): void
    {
        $website  = $this->makeWebsite();
        $mailable = new WebsiteDownAlert($website);
        $mailable->build();

        $this->assertSame('emails.website-down', $mailable->view);
    }
}
