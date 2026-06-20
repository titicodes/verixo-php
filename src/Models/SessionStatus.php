<?php

declare(strict_types=1);

namespace Verixo\Models;

final class SessionStatus
{
    public function __construct(
        public readonly string $sessionToken,
        public readonly string $status,
        public readonly string $otpCode,
        public readonly int $slaRemainingSeconds,
        public readonly string $failureReason,
        public readonly string $aggregatorType,
        public readonly int $healthScore,
        public readonly bool $privacyMode,
        public readonly string $channel,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            sessionToken: (string) $data['sessionToken'],
            status: (string) $data['status'],
            otpCode: (string) ($data['otpCode'] ?? ''),
            slaRemainingSeconds: (int) ($data['slaRemainingSeconds'] ?? 0),
            failureReason: (string) ($data['failureReason'] ?? ''),
            aggregatorType: (string) ($data['aggregatorType'] ?? ''),
            healthScore: (int) ($data['healthScore'] ?? 0),
            privacyMode: (bool) ($data['privacyMode'] ?? false),
            channel: (string) ($data['channel'] ?? ''),
        );
    }
}
