<?php

namespace Tests\Feature;

use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function testBasicTest()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /** @test */
    public function home_page_renders_client_select_options(): void
    {
        Client::factory()->create(['email' => 'alice@example.com']);
        Client::factory()->create(['email' => 'bob@example.com']);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('alice@example.com');
        $response->assertSee('bob@example.com');
        $response->assertSee('client-select');
    }

    /** @test */
    public function home_page_renders_with_no_clients(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('-- Choose a client --');
    }
}
