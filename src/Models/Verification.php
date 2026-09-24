<?php

declare(strict_types=1);

namespace Verixo\Models;

/**
 * One code sent to one of your users. status is pending, approved, expired, failed or cancelled.
 */
final class Verification
{
    public function __construct(
        public readonly string $id,
        public readonly string $to,
        public readonly string $channel,
        public readonly string $status,
        public readonly int $attemptsRemaining,
        public readonly float $priceUsd,
        public readonly bool $testMode,
        public readonly string $expiresAt,
        public readonly string $createdAt,
        public readonly ?string $approvedAt = null,
        /** Set on check() responses: true only when the code was correct. */
        public readonly ?bool $valid = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id:                (string) ($data['id'] ?? ''),
            to:                (string) ($data['to'] ?? ''),
            channel:           (string) ($data['channel'] ?? 'sms'),
            status:            (string) ($data['status'] ?? ''),
            attemptsRemaining: (int)    ($data['attemptsRemaining'] ?? 0),
            priceUsd:          (float)  ($data['priceUsd'] ?? 0),
            testMode:          (bool)   ($data['testMode'] ?? false),
            expiresAt:         (string) ($data['expiresAt'] ?? ''),
            createdAt:         (string) ($data['createdAt'] ?? ''),
            approvedAt:        isset($data['approvedAt']) ? (string) $data['approvedAt'] : null,
            valid:             isset($data['valid']) ? (bool) $data['valid'] : null,
        );
    }
}
