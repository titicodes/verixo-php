<?php

declare(strict_types=1);

namespace Verixo\Http;

use Verixo\Exception\VerixoException;

final class HttpClient
{
    private const DEFAULT_BASE_URL = 'https://api.verifiedcore.com';

    public readonly string $apiKey;
    public readonly string $baseUrl;
    public readonly int $timeout;

    public function __construct(string $apiKey, ?string $baseUrl = null, int $timeout = 30)
    {
        if ($apiKey === '') {
            throw new \InvalidArgumentException("Verixo: an API key (or JWT) is required, e.g. new Client('vc_test_...')");
        }
        $this->apiKey = $apiKey;
        $this->baseUrl = rtrim($baseUrl ?? self::DEFAULT_BASE_URL, '/');
        $this->timeout = $timeout;
    }

    private function authorizationHeader(): string
    {
        // The gateway classifies the credential by sniffing the raw Authorization header for a
        // vc_test_/vc_live_ prefix -- a "Bearer " prefix on an API key would make it misclassify
        // the request as a (malformed) JWT and reject it, so API keys go out unprefixed.
        $isApiKey = str_starts_with($this->apiKey, 'vc_test_') || str_starts_with($this->apiKey, 'vc_live_');
        return $isApiKey ? $this->apiKey : "Bearer {$this->apiKey}";
    }

    /** @return array<string, mixed>|null */
    public function get(string $path): ?array
    {
        return $this->request('GET', $path);
    }

    /**
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>|null
     */
    public function post(string $path, ?array $body = null): ?array
    {
        return $this->request('POST', $path, $body);
    }

    /**
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>|null
     */
    public function put(string $path, ?array $body = null): ?array
    {
        return $this->request('PUT', $path, $body);
    }

    public function delete(string $path): void
    {
        $this->request('DELETE', $path);
    }

    /**
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>|null
     */
    private function request(string $method, string $path, ?array $body = null): ?array
    {
        $ch = curl_init("{$this->baseUrl}{$path}");
        $headers = ["Authorization: {$this->authorizationHeader()}"];

        $options = [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_HTTPHEADER => $headers,
        ];

        if ($body !== null) {
            $headers[] = 'Content-Type: application/json';
            $options[CURLOPT_HTTPHEADER] = $headers;
            $options[CURLOPT_POSTFIELDS] = json_encode($body, JSON_THROW_ON_ERROR);
        }

        curl_setopt_array($ch, $options);
        $responseBody = curl_exec($ch);

        if (!is_string($responseBody)) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new VerixoException("Network error: {$error}", 0);
        }

        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($status < 200 || $status >= 300) {
            throw VerixoException::fromResponse($status, $responseBody);
        }

        if ($status === 204 || $responseBody === '') {
            return null;
        }

        $decoded = json_decode($responseBody, true);
        return is_array($decoded) ? $decoded : null;
    }

    /** ws:// or wss:// origin derived from baseUrl, for the OTP push subscription. */
    public function wsOrigin(): string
    {
        if (str_starts_with($this->baseUrl, 'https')) {
            return 'wss' . substr($this->baseUrl, strlen('https'));
        }
        return 'ws' . substr($this->baseUrl, strlen('http'));
    }
}
