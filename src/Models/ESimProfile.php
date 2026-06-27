<?php

declare(strict_types=1);

namespace Verixo\Models;

final class ESimProfile
{
    public function __construct(
        public readonly string $profileId,
        public readonly string $iccid,
        public readonly string $activationCode,
        public readonly string $qrCodeUrl,
        public readonly string $directAppleInstallUrl,
        public readonly string $smdpAddress,
        public readonly string $matchingId,
        public readonly string $apnType,
        public readonly string $apnValue,
        public readonly bool $isRoaming,
        public readonly string $carrierName,
        public readonly float $dataGbIncluded,
        public readonly int $validityDays,
        public readonly string $countryCode,
        public readonly string $status,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            profileId:            (string) ($data['profileId'] ?? ''),
            iccid:                (string) ($data['iccid'] ?? ''),
            activationCode:       (string) ($data['activationCode'] ?? ''),
            qrCodeUrl:            (string) ($data['qrCodeUrl'] ?? ''),
            directAppleInstallUrl:(string) ($data['directAppleInstallUrl'] ?? ''),
            smdpAddress:          (string) ($data['smdpAddress'] ?? ''),
            matchingId:           (string) ($data['matchingId'] ?? ''),
            apnType:              (string) ($data['apnType'] ?? ''),
            apnValue:             (string) ($data['apnValue'] ?? ''),
            isRoaming:            (bool)   ($data['isRoaming'] ?? false),
            carrierName:          (string) ($data['carrierName'] ?? ''),
            dataGbIncluded:       (float)  ($data['dataGbIncluded'] ?? 0),
            validityDays:         (int)    ($data['validityDays'] ?? 0),
            countryCode:          (string) ($data['countryCode'] ?? ''),
            status:               (string) ($data['status'] ?? ''),
        );
    }
}
