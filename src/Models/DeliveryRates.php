<?php

declare(strict_types=1);

namespace Verixo\Models;

final class DeliveryRates
{
    /** @param DeliveryRate[] $rates */
    public function __construct(
        public readonly array $rates,
        public readonly string $updatedAt,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            rates: array_map(
                static fn (array $r) => DeliveryRate::fromArray($r),
                $data['rates'] ?? [],
            ),
            updatedAt: (string) ($data['updatedAt'] ?? ''),
        );
    }
}
