<?php

declare(strict_types=1);

namespace Verixo\Models;

final class DeliveryRate
{
    public function __construct(
        public readonly string $countryCode,
        public readonly string $countryName,
        public readonly string $countryFlag,
        public readonly float $rate,
        public readonly string $latency,
        public readonly int $totalDeliveries,
        public readonly string $updatedAt,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            countryCode: (string) ($data['countryCode'] ?? ''),
            countryName: (string) ($data['countryName'] ?? ''),
            countryFlag: (string) ($data['countryFlag'] ?? ''),
            rate: (float) ($data['rate'] ?? 0),
            latency: (string) ($data['latency'] ?? ''),
            totalDeliveries: (int) ($data['totalDeliveries'] ?? 0),
            updatedAt: (string) ($data['updatedAt'] ?? ''),
        );
    }
}
