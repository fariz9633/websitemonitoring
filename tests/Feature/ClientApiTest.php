<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Website;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientApiTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_returns_all_clients_ordered_by_email(): void
    {
        Client::factory()->create(['email' => 'zebra@example.com']);
        Client::factory()->create(['email' => 'alpha@example.com']);

        $response = $this->getJson('/api/clients');

        $response->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.email', 'alpha@example.com')
            ->assertJsonPath('data.1.email', 'zebra@example.com');
    }

    /** @test */
    public function it_returns_only_id_and_email_for_clients(): void
    {
        Client::factory()->create(['email' => 'test@example.com']);

        $response = $this->getJson('/api/clients');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [['id', 'email']],
            ]);
    }

    /** @test */
    public function it_returns_an_empty_list_when_no_clients_exist(): void
    {
        $response = $this->getJson('/api/clients');

        $response->assertOk()->assertJsonCount(0, 'data');
    }

    /** @test */
    public function it_returns_websites_for_a_client_ordered_by_url(): void
    {
        $client = Client::factory()->create();
        Website::factory()->create(['client_id' => $client->id, 'url' => 'https://zebra.com']);
        Website::factory()->create(['client_id' => $client->id, 'url' => 'https://alpha.com']);

        $response = $this->getJson("/api/clients/{$client->id}/websites");

        $response->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.url', 'https://alpha.com')
            ->assertJsonPath('data.1.url', 'https://zebra.com');
    }

    /** @test */
    public function it_returns_only_id_and_url_for_websites(): void
    {
        $client  = Client::factory()->create();
        Website::factory()->create(['client_id' => $client->id]);

        $response = $this->getJson("/api/clients/{$client->id}/websites");

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [['id', 'url']],
            ]);
    }

    /** @test */
    public function it_returns_empty_websites_for_a_client_with_none(): void
    {
        $client = Client::factory()->create();

        $response = $this->getJson("/api/clients/{$client->id}/websites");

        $response->assertOk()->assertJsonCount(0, 'data');
    }

    /** @test */
    public function it_returns_404_for_a_non_existent_client(): void
    {
        $response = $this->getJson('/api/clients/9999/websites');

        $response->assertNotFound();
    }

    /** @test */
    public function it_does_not_return_websites_belonging_to_other_clients(): void
    {
        $clientA = Client::factory()->create();
        $clientB = Client::factory()->create();

        Website::factory()->create(['client_id' => $clientA->id, 'url' => 'https://a.com']);
        Website::factory()->create(['client_id' => $clientB->id, 'url' => 'https://b.com']);

        $response = $this->getJson("/api/clients/{$clientA->id}/websites");

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.url', 'https://a.com');
    }
}
