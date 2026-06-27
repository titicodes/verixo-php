<?php

declare(strict_types=1);

namespace Verixo\Models;

final class WalletBalance
{
    public function __construct(
        public readonly float $balanceUsd,
        public readonly int $refundsToday,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            balanceUsd:    (float) ($data['balanceUsd'] ?? 0),
            refundsToday:  (int)   ($data['refundsToday'] ?? 0),
        );
    }
}
