<?php

namespace App\Jobs;

use App\Mail\WebsiteDownAlert;
use App\Models\Website;
use App\Services\UptimeChecker;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class CheckWebsiteUptime implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    
    public int $tries = 2;

    public Website $website;

    public function __construct(Website $website)
    {
        $this->website = $website;
    }

    public function handle(UptimeChecker $checker): void
    {
        $result = $checker->check($this->website);

        
        $this->website->monitorLogs()->create($result);

        if (! $result['is_up']) {
            $this->sendAlert();
        }
    }

    private function sendAlert(): void
    {
        
        $this->website->loadMissing('client');
        $clientEmail = $this->website->client->email;

        try {
            Mail::to($clientEmail)->send(new WebsiteDownAlert($this->website));
        } catch (\Throwable $e) {
            Log::error('Failed to send downtime alert', [
                'website'  => $this->website->url,
                'client'   => $clientEmail,
                'error'    => $e->getMessage(),
            ]);
        }
    }
}
