<?php

declare(strict_types=1);

namespace Verixo\Models;

final class VirtualNumber
{
    public function __construct(
        public readonly string $numberId,
        public readonly string $number,
        public readonly string $e164Number,
        public readonly int $healthScore,
        public readonly string $numberType,
        public readonly string $countryCode,
        public readonly string $countryName,
        public readonly string $countryFlag,
        public readonly float $priceUsd,
        public readonly float $deliveryRate,
        public readonly ?int $avgLatencyMs,
        public readonly bool $available,
        public readonly string $scoreColor,
        public readonly string $carrierName,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            numberId: (string) $data['numberId'],
            number: (string) $data['number'],
            e164Number: (string) $data['e164Number'],
            healthScore: (int) $data['healthScore'],
            numberType: (string) $data['numberType'],
            countryCode: (string) $data['countryCode'],
            countryName: (string) $data['countryName'],
            countryFlag: (string) $data['countryFlag'],
            priceUsd: (float) $data['priceUsd'],
            deliveryRate: (float) $data['deliveryRate'],
            avgLatencyMs: isset($data['avgLatencyMs']) ? (int) $data['avgLatencyMs'] : null,
            available: (bool) $data['available'],
            scoreColor: (string) $data['scoreColor'],
            carrierName: (string) $data['carrierName'],
        );
    }
}
