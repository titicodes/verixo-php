<?php

declare(strict_types=1);

namespace Verixo\Models;

final class OtpPush
{
    public function __construct(
        public readonly string $sessionToken,
        public readonly string $otp,
        public readonly string $e164Number,
        public readonly string $serviceSlug,
        public readonly bool $privacyMode,
        public readonly string $deliveredAt,
        /** Milliseconds between calling subscribe() and this push arriving -- not from the server. */
        public readonly int $latencyMs,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data, int $latencyMs): self
    {
        return new self(
            sessionToken: (string) ($data['sessionToken'] ?? ''),
            otp: (string) ($data['otp'] ?? ''),
            e164Number: (string) ($data['e164Number'] ?? ''),
            serviceSlug: (string) ($data['serviceSlug'] ?? ''),
            privacyMode: (bool) ($data['privacyMode'] ?? false),
            deliveredAt: (string) ($data['deliveredAt'] ?? ''),
            latencyMs: $latencyMs,
        );
    }
}
