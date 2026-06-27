<?php

declare(strict_types=1);

namespace Verixo\Resources;

use Verixo\Http\HttpClient;
use Verixo\Models\ESimPackage;
use Verixo\Models\ESimProfile;

final class ESim
{
    public function __construct(private readonly HttpClient $http)
    {
    }

    /**
     * List available eSIM packages for a country via Airalo.
     * No authentication required.
     *
     * @return ESimPackage[]
     */
    public function listPackages(string $countryCode, int $days = 30): array
    {
        $query = http_build_query(['countryCode' => $countryCode, 'days' => $days]);
        $data  = $this->http->get("/api/v1/esim/packages?{$query}");
        return array_map(
            static fn(array $p) => ESimPackage::fromArray($p),
            $data ?? [],
        );
    }

    /**
     * Purchase an eSIM. The gateway debits your wallet and returns
     * activation info including the QR code URL and LPA activation code.
     *
     * $profile = $vc->esim->purchase('airalo-ng-1gb', 'NG', 9.99);
     * echo $profile->activationCode; // "LPA:1$smdp$matching_id"
     */
    public function purchase(string $packageId, string $countryCode, float $priceUsd): ESimProfile
    {
        $data = $this->http->post('/api/v1/esim/purchase', [
            'packageId'   => $packageId,
            'countryCode' => $countryCode,
            'priceUsd'    => $priceUsd,
        ]);
        return ESimProfile::fromArray($data ?? []);
    }

    /**
     * List all eSIM profiles provisioned for the authenticated user.
     *
     * @return ESimProfile[]
     */
    public function list(): array
    {
        $data = $this->http->get('/api/v1/esim/my');
        return array_map(
            static fn(array $p) => ESimProfile::fromArray($p),
            $data ?? [],
        );
    }

    /**
     * Check current data balance for a provisioned eSIM by its ICCID.
     *
     * @return array<string, mixed>
     */
    public function usage(string $iccid): array
    {
        return $this->http->get("/api/v1/esim/{$iccid}/usage") ?? [];
    }
}
