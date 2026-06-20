<?php

declare(strict_types=1);

namespace Verixo\Resources;

use Verixo\Http\HttpClient;
use Verixo\Models\DeliveryRates;

final class Analytics
{
    public function __construct(private readonly HttpClient $http)
    {
    }

    /** Public delivery-rate stats by country for a service. No auth required by the API itself. */
    public function rates(string $serviceSlug = 'whatsapp'): DeliveryRates
    {
        $data = $this->http->get('/api/v1/analytics/rates?serviceSlug=' . rawurlencode($serviceSlug));
        return DeliveryRates::fromArray($data ?? []);
    }
}
