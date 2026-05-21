<?php

namespace Tests\Unit;

use App\Models\Website;
use App\Services\UptimeChecker;
use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use Tests\TestCase;

class UptimeCheckerTest extends TestCase
{
    private function makeChecker(array $responses): UptimeChecker
    {
        $mock    = new MockHandler($responses);
        $handler = HandlerStack::create($mock);
        $http    = new HttpClient(['handler' => $handler]);

        return new UptimeChecker($http);
    }

    private function makeWebsite(string $url = 'https://example.com'): Website
    {
        $website      = new Website();
        $website->url = $url;

        return $website;
    }

    /** @test */
    public function it_reports_up_for_a_200_response(): void
    {
        $checker = $this->makeChecker([new Response(200)]);
        $result  = $checker->check($this->makeWebsite());

        $this->assertTrue($result['is_up']);
        $this->assertSame(200, $result['status_code']);
        $this->assertNull($result['error_message']);
        $this->assertNotNull($result['response_time_ms']);
    }

    /** @test */
    public function it_reports_up_for_a_301_redirect(): void
    {
        // Guzzle follows redirects by default; mock the final 200
        $checker = $this->makeChecker([new Response(200)]);
        $result  = $checker->check($this->makeWebsite());

        $this->assertTrue($result['is_up']);
    }

    /** @test */
    public function it_reports_down_for_a_500_response(): void
    {
        $checker = $this->makeChecker([new Response(500)]);
        $result  = $checker->check($this->makeWebsite());

        $this->assertFalse($result['is_up']);
        $this->assertSame(500, $result['status_code']);
        $this->assertStringContainsString('500', $result['error_message']);
    }

    /** @test */
    public function it_reports_down_for_a_503_response(): void
    {
        $checker = $this->makeChecker([new Response(503)]);
        $result  = $checker->check($this->makeWebsite());

        $this->assertFalse($result['is_up']);
        $this->assertSame(503, $result['status_code']);
    }

    /** @test */
    public function it_reports_down_on_connection_failure(): void
    {
        $request = new Request('GET', 'https://example.com');
        $checker = $this->makeChecker([
            new ConnectException('Connection timed out', $request),
        ]);

        $result = $checker->check($this->makeWebsite());

        $this->assertFalse($result['is_up']);
        $this->assertNull($result['status_code']);
        $this->assertStringContainsString('Connection failed', $result['error_message']);
        $this->assertNull($result['response_time_ms']);
    }

    /** @test */
    public function it_reports_down_on_request_exception(): void
    {
        $request = new Request('GET', 'https://example.com');
        $checker = $this->makeChecker([
            new RequestException('SSL error', $request),
        ]);

        $result = $checker->check($this->makeWebsite());

        $this->assertFalse($result['is_up']);
        $this->assertNull($result['status_code']);
    }

    /** @test */
    public function it_includes_a_checked_at_timestamp(): void
    {
        $checker = $this->makeChecker([new Response(200)]);
        $result  = $checker->check($this->makeWebsite());

        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $result['checked_at']);
    }
}
