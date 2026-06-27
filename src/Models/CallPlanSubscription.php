<?php

declare(strict_types=1);

namespace Verixo\Models;

final class CallPlanSubscription
{
    public function __construct(
        public readonly string $id,
        public readonly string $userId,
        public readonly string $tier,
        public readonly string $status,
        public readonly int $minutesUsed,
        public readonly int $minutesTotal,
        public readonly int $highCostMinutesUsed,
        public readonly int $highCostMinutesTotal,
        public readonly string $renewsAt,
        public readonly string $createdAt,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id:                  (string) ($data['id'] ?? ''),
            userId:              (string) ($data['userId'] ?? ''),
            tier:                (string) ($data['tier'] ?? ''),
            status:              (string) ($data['status'] ?? ''),
            minutesUsed:         (int)    ($data['minutesUsed'] ?? 0),
            minutesTotal:        (int)    ($data['minutesTotal'] ?? 0),
            highCostMinutesUsed: (int)    ($data['highCostMinutesUsed'] ?? 0),
            highCostMinutesTotal:(int)    ($data['highCostMinutesTotal'] ?? 0),
            renewsAt:            (string) ($data['renewsAt'] ?? ''),
            createdAt:           (string) ($data['createdAt'] ?? ''),
        );
    }
}
