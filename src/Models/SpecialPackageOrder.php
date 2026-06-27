<?php

declare(strict_types=1);

namespace Verixo\Models;

final class SpecialPackageOrder
{
    public function __construct(
        public readonly string $orderId,
        public readonly string $userId,
        public readonly string $packageType,
        public readonly string $status,
        public readonly bool $smsCreditsAdded,
        public readonly bool $callPlanProvisioned,
        public readonly bool $eSimProvisioned,
        public readonly bool $virtualNumberProvisioned,
        public readonly bool $apiAccessProvisioned,
        public readonly bool $privacyModeEnabled,
        public readonly string $createdAt,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            orderId:                 (string) ($data['orderId'] ?? $data['id'] ?? ''),
            userId:                  (string) ($data['userId'] ?? ''),
            packageType:             (string) ($data['packageType'] ?? ''),
            status:                  (string) ($data['status'] ?? ''),
            smsCreditsAdded:         (bool)   ($data['smsCreditsAdded'] ?? false),
            callPlanProvisioned:     (bool)   ($data['callPlanProvisioned'] ?? false),
            eSimProvisioned:         (bool)   ($data['eSimProvisioned'] ?? false),
            virtualNumberProvisioned:(bool)   ($data['virtualNumberProvisioned'] ?? false),
            apiAccessProvisioned:    (bool)   ($data['apiAccessProvisioned'] ?? false),
            privacyModeEnabled:      (bool)   ($data['privacyModeEnabled'] ?? false),
            createdAt:               (string) ($data['createdAt'] ?? ''),
        );
    }
}
