<?php

declare(strict_types=1);

namespace Verixo\Models;

final class ESimPackage
{
    public function __construct(
        public readonly string $packageId,
        public readonly string $name,
        public readonly string $countryCode,
        public readonly float $dataGb,
        public readonly int $validityDays,
        public readonly float $priceUsd,
        public readonly string $slug = '',
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            packageId:   (string) ($data['packageId'] ?? $data['package_id'] ?? ''),
            name:        (string) ($data['name'] ?? ''),
            countryCode: (string) ($data['countryCode'] ?? $data['country_code'] ?? ''),
            dataGb:      (float)  ($data['dataGb'] ?? $data['data_gb'] ?? 0),
            validityDays:(int)    ($data['validityDays'] ?? $data['validity_days'] ?? 0),
            priceUsd:    (float)  ($data['priceUsd'] ?? $data['price_usd'] ?? 0),
            slug:        (string) ($data['slug'] ?? ''),
        );
    }
}
