<?php

declare(strict_types=1);

namespace Verixo;

use Verixo\Http\HttpClient;
use Verixo\Models\OtpPush;
use WebSocket\Client as WsClient;
use WebSocket\ConnectionException;
use WebSocket\TimeoutException;

final class Subscribe
{
    private const NUL = "\x00";

    /**
     * Blocks until the OTP for a session arrives over the gateway's WebSocket proxy
     * (wss://.../ws -> delivery-service's STOMP broker, topic /topic/otp/{sessionToken}),
     * or the timeout elapses. Unlike the Node/Python SDKs, this call is synchronous --
     * PHP scripts typically run to completion rather than holding an event loop open,
     * so subscribe() blocks the caller instead of returning an unsubscribe handle.
     *
     * Returns null if the timeout elapses without a push arriving.
     */
    public static function run(HttpClient $http, string $sessionToken, callable $onOtp, int $timeoutSeconds = 90): ?OtpPush
    {
        $destination = "/topic/otp/{$sessionToken}";
        $subscribedAt = microtime(true);

        $client = new WsClient("{$http->wsOrigin()}/ws");
        $client->setTimeout($timeoutSeconds);

        try {
            $client->send(self::frame('CONNECT', ['accept-version' => '1.2', 'heart-beat' => '0,0']));

            $deadline = $subscribedAt + $timeoutSeconds;
            while (microtime(true) < $deadline) {
                $remaining = (int) ceil($deadline - microtime(true));
                $client->setTimeout(max(1, $remaining));

                try {
                    $raw = $client->receive();
                } catch (TimeoutException) {
                    break;
                }

                $frame = self::parseFrame((string) $raw);
                if ($frame['command'] === 'CONNECTED') {
                    $client->send(self::frame('SUBSCRIBE', ['id' => 'sub-0', 'destination' => $destination]));
                    continue;
                }
                if ($frame['command'] === 'MESSAGE' && ($frame['headers']['destination'] ?? null) === $destination) {
                    $payload = json_decode($frame['body'], true);
                    if (!is_array($payload)) {
                        continue;
                    }
                    $latencyMs = (int) round((microtime(true) - $subscribedAt) * 1000);
                    $push = OtpPush::fromArray($payload, $latencyMs);
                    $onOtp($push);
                    return $push;
                }
            }

            return null;
        } catch (ConnectionException $e) {
            throw new \RuntimeException("WS proxy: failed to connect to {$http->wsOrigin()}/ws: {$e->getMessage()}", previous: $e);
        } finally {
            try {
                $client->close();
            } catch (\Throwable) {
                // already closed/unreachable, nothing to do
            }
        }
    }

    /** @param array<string, string> $headers */
    private static function frame(string $command, array $headers, string $body = ''): string
    {
        $headerLines = implode("\n", array_map(
            static fn (string $k, string $v) => "{$k}:{$v}",
            array_keys($headers),
            array_values($headers),
        ));
        return "{$command}\n{$headerLines}\n\n{$body}" . self::NUL;
    }

    /** @return array{command: string, headers: array<string, string>, body: string} */
    private static function parseFrame(string $raw): array
    {
        $raw = rtrim($raw, self::NUL);
        [$head, $body] = array_pad(explode("\n\n", $raw, 2), 2, '');
        $lines = explode("\n", $head);
        $command = array_shift($lines);

        $headers = [];
        foreach ($lines as $line) {
            if (str_contains($line, ':')) {
                [$key, $value] = explode(':', $line, 2);
                $headers[$key] = $value;
            }
        }

        return ['command' => $command, 'headers' => $headers, 'body' => $body];
    }
}
