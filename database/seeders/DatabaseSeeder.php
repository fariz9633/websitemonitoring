<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Website;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * In production, clients and websites are entered manually.
     * This seeder is for local development only.
     */
    public function run(): void
    {
        Client::factory(5)
            ->has(
                Website::factory()->count(3)
            )
            ->create();
    }
}
