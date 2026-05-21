<?php

namespace Tests\Feature;

use App\Jobs\CheckWebsiteUptime;
use App\Models\Client;
use App\Models\Website;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class MonitorWebsitesCommandTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_dispatches_a_job_for_every_website(): void
    {
        Queue::fake();

        $clientA = Client::factory()->create();
        $clientB = Client::factory()->create();

        Website::factory()->count(2)->for($clientA)->create();
        Website::factory()->count(3)->for($clientB)->create();

        $this->artisan('monitor:run')->assertExitCode(0);

        Queue::assertPushed(CheckWebsiteUptime::class, 5);
    }

    /** @test */
    public function it_succeeds_with_no_websites(): void
    {
        Queue::fake();

        $this->artisan('monitor:run')->assertExitCode(0);

        Queue::assertNothingPushed();
    }

    /** @test */
    public function it_dispatches_jobs_with_the_correct_website(): void
    {
        Queue::fake();

        $client  = Client::factory()->create();
        $website = Website::factory()->for($client)->create(['url' => 'https://check.me']);

        $this->artisan('monitor:run');

        Queue::assertPushed(CheckWebsiteUptime::class, function (CheckWebsiteUptime $job) use ($website) {
            return $job->website->id === $website->id;
        });
    }
}
