<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class DayDispatchClient
{
    public function register(array $payload): array
    {
        return $this->post(config('bridge.daydispatch.register_endpoint'), $payload);
    }

    public function login(array $payload): array
    {
        return $this->post(config('bridge.daydispatch.login_endpoint'), $payload);
    }
    protected function post(string $endpoint, array $payload): array
    {
        $baseUrl = rtrim((string) config('bridge.daydispatch.base_url'), '/');
        $endpoint = '/' . ltrim($endpoint, '/');

        if (blank($baseUrl) || blank(config('bridge.daydispatch.shared_key'))) {
            throw new RuntimeException('DayDispatch bridge configuration is missing.');
        }

        try {
            $response = Http::acceptJson()
                ->asJson()
                ->withHeaders([
                    'X-Bridge-Key' => config('bridge.daydispatch.shared_key'),
                    'X-Bridge-Client' => 'hello-transport-bridge',
                ])
                ->timeout((int) config('bridge.daydispatch.timeout', 20))
                ->post($baseUrl . $endpoint, $payload);
        } catch (ConnectionException $e) {
            throw new RuntimeException('DayDispatch is not reachable right now.');
        }

        $data = $response->json() ?: [];

        if ($response->failed()) {
            $message = Arr::get($data, 'message', 'DayDispatch request failed.');
            $errors = Arr::get($data, 'errors', []);

            throw new RuntimeException(
                ($message ?: 'DayDispatch request failed.') .
                ($errors ? ' ' . json_encode($errors) : '')
            );
        }

        return is_array($data) ? $data : [];
    }

}
