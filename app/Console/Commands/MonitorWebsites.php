<?php

namespace App\Console\Commands;

use App\Jobs\CheckWebsiteUptime;
use App\Models\Website;
use Illuminate\Console\Command;

class MonitorWebsites extends Command
{
    protected $signature   = 'monitor:run';
    protected $description = 'Dispatch uptime check jobs for all monitored websites';

    public function handle(): int
    {
        $count = 0;

        // Eager-load client to avoid N+1 inside the job constructor
        Website::with('client')->each(function (Website $website) use (&$count) {
            CheckWebsiteUptime::dispatch($website);
            $count++;
        });

        $this->info("Dispatched {$count} uptime check job(s).");

        return self::SUCCESS;
    }
}
