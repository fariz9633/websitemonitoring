<?php

namespace App\Providers;

use App\Services\UptimeChecker;
use GuzzleHttp\Client as HttpClient;
use Illuminate\Support\ServiceProvider;

class UptimeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UptimeChecker::class, function () {
            return new UptimeChecker(new HttpClient());
        });
    }
}
