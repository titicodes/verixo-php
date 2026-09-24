<?php

declare(strict_types=1);

namespace Verixo\Models;

final class VerifySettings
{
    /** @param string[] $allowedCountries */
    public function __construct(
        public readonly ?string $brandName,
        public readonly array $allowedCountries,
        public readonly int $codeLength,
        public readonly int $ttlSeconds,
        public readonly ?string $pausedUntil = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        $countries = is_array($data['allowedCountries'] ?? null) ? $data['allowedCountries'] : [];
        return new self(
            brandName:        isset($data['brandName']) ? (string) $data['brandName'] : null,
            allowedCountries: array_values(array_map('strval', $countries)),
            codeLength:       (int) ($data['codeLength'] ?? 6),
            ttlSeconds:       (int) ($data['ttlSeconds'] ?? 300),
            pausedUntil:      isset($data['pausedUntil']) ? (string) $data['pausedUntil'] : null,
        );
    }
}
