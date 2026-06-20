<?php

declare(strict_types=1);

namespace Verixo\Resources;

use Verixo\Http\HttpClient;
use Verixo\Models\SessionStatus;

final class Sessions
{
    public function __construct(private readonly HttpClient $http)
    {
    }

    /** Poll a session's current delivery status. */
    public function get(string $sessionToken): SessionStatus
    {
        $data = $this->http->get('/api/v1/numbers/session/' . rawurlencode($sessionToken));
        return SessionStatus::fromArray($data ?? []);
    }

    /**
     * Poll until the session reaches a terminal state (DELIVERED, REFUNDED, EXPIRED,
     * FAILED) or the timeout elapses. Prefer Client::subscribe() for real-time push --
     * this is a fallback for environments where a persistent WebSocket isn't
     * practical (e.g. simple scripts, cron jobs).
     */
    public function waitForOtp(string $sessionToken, int $timeoutSeconds = 90, int $intervalSeconds = 2): SessionStatus
    {
        $deadline = microtime(true) + $timeoutSeconds;
        while (true) {
            $session = $this->get($sessionToken);
            if ($session->status !== 'PENDING') {
                return $session;
            }
            if (microtime(true) >= $deadline) {
                return $session;
            }
            sleep($intervalSeconds);
        }
    }
}
