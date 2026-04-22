<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class HrPortalClient
{
    public function login(array $payload): array
    {
        return $this->post(
            (string) config('bridge.hrportal.sso_endpoint', '/bridge/login'),
            $payload,
            'HR portal login failed.'
        );
    }

    public function createEmployee(array $payload): array
    {
        return $this->post(
            (string) config('bridge.hrportal.create_employee_endpoint', '/bridge/employee/create'),
             $payload,

            'HR portal employee creation failed.'
        );
    }

    protected function post(string $endpoint, array $payload, string $fallbackMessage): array
    {
        $baseUrl = rtrim((string) config('bridge.hrportal.base_url'), '/');
        $endpoint = '/' . ltrim($endpoint, '/');

        if (blank($baseUrl) || blank(config('bridge.hrportal.shared_key'))) {
            throw new RuntimeException('HR portal bridge configuration is incomplete.');
        }

        try {
            $response = Http::acceptJson()
                ->asJson()
                ->withHeaders([
                    'X-Bridge-Key' => config('bridge.hrportal.shared_key'),
                    'X-Bridge-Client' => 'hello-transport-bridge',
                ])
                ->timeout(20)
                ->post($baseUrl . $endpoint, $payload);
        } catch (ConnectionException $e) {
            throw new RuntimeException('HR portal is not reachable right now.');
        }

        $data = $response->json() ?: [];

        if ($response->failed()) {
            $message = Arr::get($data, 'message', $fallbackMessage);
            $errors = Arr::get($data, 'errors', []);

            throw new RuntimeException(
                ($message ?: $fallbackMessage) .
                ($errors ? ' ' . json_encode($errors) : '')
            );
        }

        return is_array($data) ? $data : [];
    }
}