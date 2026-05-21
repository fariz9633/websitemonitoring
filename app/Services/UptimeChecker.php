<?php

namespace App\Services;

use App\Models\Website;
use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Exception\ConnectException;
use Illuminate\Support\Carbon;

class UptimeChecker
{
    private HttpClient $http;

    /** Timeout in seconds as required by spec */
    private const TIMEOUT_SECONDS = 10;

    public function __construct(HttpClient $http)
    {
        $this->http = $http;
    }

    /**
     * Check a single website and return a result array.
     *
     * @return array{is_up: bool, status_code: int|null, error_message: string|null, response_time_ms: int|null, checked_at: Carbon}
     */
    public function check(Website $website): array
    {
        $start = microtime(true);

        try {
            $response = $this->http->get($website->url, [
                'timeout'         => self::TIMEOUT_SECONDS,
                'connect_timeout' => self::TIMEOUT_SECONDS,
                'http_errors'     => false, // handle 4xx/5xx ourselves
                'allow_redirects' => true,
            ]);

            $elapsed    = (int) round((microtime(true) - $start) * 1000);
            $statusCode = $response->getStatusCode();
            $isUp       = $statusCode >= 200 && $statusCode < 400;

            return [
                'is_up'            => $isUp,
                'status_code'      => $statusCode,
                'error_message'    => $isUp ? null : "HTTP {$statusCode}",
                'response_time_ms' => $elapsed,
                'checked_at'       => Carbon::now(),
            ];
        } catch (ConnectException $e) {
            //  timeouts and connection failures
            return [
                'is_up'            => false,
                'status_code'      => null,
                'error_message'    => 'Connection failed: ' . $e->getMessage(),
                'response_time_ms' => null,
                'checked_at'       => Carbon::now(),
            ];
        } catch (RequestException $e) {
            $statusCode = $e->hasResponse() ? $e->getResponse()->getStatusCode() : null;

            return [
                'is_up'            => false,
                'status_code'      => $statusCode,
                'error_message'    => $e->getMessage(),
                'response_time_ms' => null,
                'checked_at'       => Carbon::now(),
            ];
        }
    }
}
