<?php

namespace Tests\Feature;

use App\Jobs\CheckWebsiteUptime;
use App\Mail\WebsiteDownAlert;
use App\Models\Client;
use App\Models\MonitorLog;
use App\Models\Website;
use App\Services\UptimeChecker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CheckWebsiteUptimeJobTest extends TestCase
{
    use RefreshDatabase;

    private function mockChecker(array $result): void
    {
        $mock = $this->createMock(UptimeChecker::class);
        $mock->method('check')->willReturn($result);

        $this->app->instance(UptimeChecker::class, $mock);
    }

    private function upResult(): array
    {
        return [
            'is_up'            => true,
            'status_code'      => 200,
            'error_message'    => null,
            'response_time_ms' => 120,
            'checked_at'       => Carbon::now(),
        ];
    }

    private function downResult(): array
    {
        return [
            'is_up'            => false,
            'status_code'      => 503,
            'error_message'    => 'Service Unavailable',
            'response_time_ms' => null,
            'checked_at'       => Carbon::now(),
        ];
    }

    /** @test */
    public function it_creates_a_monitor_log_when_website_is_up(): void
    {
        $this->mockChecker($this->upResult());
        Mail::fake();

        $website = Website::factory()->for(Client::factory())->create();

        (new CheckWebsiteUptime($website))->handle(app(UptimeChecker::class));

        $this->assertDatabaseHas('monitor_logs', [
            'website_id' => $website->id,
            'is_up'      => true,
            'status_code'=> 200,
        ]);
    }

    /** @test */
    public function it_does_not_send_email_when_website_is_up(): void
    {
        $this->mockChecker($this->upResult());
        Mail::fake();

        $website = Website::factory()->for(Client::factory())->create();

        (new CheckWebsiteUptime($website))->handle(app(UptimeChecker::class));

        Mail::assertNothingSent();
    }

    /** @test */
    public function it_creates_a_monitor_log_when_website_is_down(): void
    {
        $this->mockChecker($this->downResult());
        Mail::fake();

        $website = Website::factory()->for(Client::factory())->create();

        (new CheckWebsiteUptime($website))->handle(app(UptimeChecker::class));

        $this->assertDatabaseHas('monitor_logs', [
            'website_id'    => $website->id,
            'is_up'         => false,
            'status_code'   => 503,
            'error_message' => 'Service Unavailable',
        ]);
    }

    /** @test */
    public function it_sends_an_alert_email_when_website_is_down(): void
    {
        $this->mockChecker($this->downResult());
        Mail::fake();

        $client  = Client::factory()->create(['email' => 'owner@example.com']);
        $website = Website::factory()->for($client)->create(['url' => 'https://down.example.com']);

        (new CheckWebsiteUptime($website))->handle(app(UptimeChecker::class));

        Mail::assertQueued(WebsiteDownAlert::class, function (WebsiteDownAlert $mail) use ($client, $website) {
            return $mail->hasTo($client->email)
                && $mail->website->id === $website->id;
        });
    }

    /** @test */
    public function it_only_sends_one_email_per_check(): void
    {
        $this->mockChecker($this->downResult());
        Mail::fake();

        $website = Website::factory()->for(Client::factory())->create();

        (new CheckWebsiteUptime($website))->handle(app(UptimeChecker::class));

        Mail::assertQueued(WebsiteDownAlert::class, 1);
    }

    /** @test */
    public function it_persists_exactly_one_log_entry_per_check(): void
    {
        $this->mockChecker($this->upResult());
        Mail::fake();

        $website = Website::factory()->for(Client::factory())->create();

        (new CheckWebsiteUptime($website))->handle(app(UptimeChecker::class));

        $this->assertSame(1, MonitorLog::where('website_id', $website->id)->count());
    }
}
