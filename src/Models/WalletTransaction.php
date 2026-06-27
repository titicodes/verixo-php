<?php

declare(strict_types=1);

namespace Verixo\Models;

final class WalletTransaction
{
    public function __construct(
        public readonly string $id,
        public readonly string $type,
        public readonly float $amountUsd,
        public readonly string $description,
        public readonly string $referenceId,
        public readonly float $balanceAfterUsd,
        public readonly string $createdAt,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id:              (string) ($data['id'] ?? ''),
            type:            (string) ($data['type'] ?? ''),
            amountUsd:       (float)  ($data['amountUsd'] ?? 0),
            description:     (string) ($data['description'] ?? ''),
            referenceId:     (string) ($data['referenceId'] ?? ''),
            balanceAfterUsd: (float)  ($data['balanceAfterUsd'] ?? 0),
            createdAt:       (string) ($data['createdAt'] ?? ''),
        );
    }
}
