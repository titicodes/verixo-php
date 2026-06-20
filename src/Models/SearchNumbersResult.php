<?php

declare(strict_types=1);

namespace Verixo\Models;

final class SearchNumbersResult
{
    /** @param VirtualNumber[] $numbers */
    public function __construct(
        public readonly array $numbers,
        public readonly int $totalAvailable,
        public readonly string $countryCode,
        public readonly string $serviceSlug,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            numbers: array_map(
                static fn (array $n) => VirtualNumber::fromArray($n),
                $data['numbers'] ?? [],
            ),
            totalAvailable: (int) ($data['totalAvailable'] ?? 0),
            countryCode: (string) ($data['countryCode'] ?? ''),
            serviceSlug: (string) ($data['serviceSlug'] ?? ''),
        );
    }
}
