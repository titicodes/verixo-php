<?php

declare(strict_types=1);

namespace Verixo\Models;

final class PurchaseResult
{
    public function __construct(
        public readonly string $sessionToken,
        public readonly string $purchaseId,
        public readonly string $webSocketTopic,
        public readonly string $e164Number,
        public readonly int $healthScoreAtPurchase,
        public readonly string $scoreColor,
        public readonly string $carrierType,
        public readonly string $aggregatorType,
        public readonly float $priceUsd,
        public readonly int $slaRemainingSeconds,
        public readonly string $slaExpiresAt,
        public readonly bool $privacyMode,
        public readonly string $confidenceLabel,
        public readonly string $channel,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            sessionToken: (string) $data['sessionToken'],
            purchaseId: (string) $data['purchaseId'],
            webSocketTopic: (string) ($data['webSocketTopic'] ?? ''),
            e164Number: (string) $data['e164Number'],
            healthScoreAtPurchase: (int) $data['healthScoreAtPurchase'],
            scoreColor: (string) $data['scoreColor'],
            carrierType: (string) $data['carrierType'],
            aggregatorType: (string) $data['aggregatorType'],
            priceUsd: (float) $data['priceUsd'],
            slaRemainingSeconds: (int) $data['slaRemainingSeconds'],
            slaExpiresAt: (string) ($data['slaExpiresAt'] ?? ''),
            privacyMode: (bool) $data['privacyMode'],
            confidenceLabel: (string) ($data['confidenceLabel'] ?? ''),
            channel: (string) ($data['channel'] ?? ''),
        );
    }
}
