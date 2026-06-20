<?php

declare(strict_types=1);

namespace Verixo\Resources;

use Verixo\Http\HttpClient;
use Verixo\Models\PurchaseResult;
use Verixo\Models\SearchNumbersResult;

final class Numbers
{
    public function __construct(private readonly HttpClient $http)
    {
    }

    /**
     * Browse available numbers ranked by Health Score (TM). No purchase is made.
     *
     * @param array{serviceSlug: string, countryCode?: string, minScore?: int, limit?: int} $params
     */
    public function search(array $params): SearchNumbersResult
    {
        $query = ['serviceSlug' => $params['serviceSlug']];
        if (isset($params['countryCode'])) {
            $query['countryCode'] = $params['countryCode'];
        }
        if (isset($params['minScore'])) {
            $query['minScore'] = (string) $params['minScore'];
        }
        if (isset($params['limit'])) {
            $query['limit'] = (string) $params['limit'];
        }

        $data = $this->http->get('/api/v1/numbers/search?' . http_build_query($query));
        return SearchNumbersResult::fromArray($data ?? []);
    }

    /**
     * Buy a number for a service + country. The server picks the best available
     * candidate by Health Score automatically -- there's no numberId parameter,
     * since by the time you'd pass one back the number may already be gone.
     *
     * @param array{serviceSlug: string, countryCode: string, privacyMode?: bool, testMode?: bool, channel?: string} $params
     */
    public function purchase(array $params): PurchaseResult
    {
        $body = [
            'serviceSlug' => $params['serviceSlug'],
            'countryCode' => $params['countryCode'],
            'privacyMode' => $params['privacyMode'] ?? false,
            'testMode' => $params['testMode'] ?? false,
            'channel' => $params['channel'] ?? 'SMS',
        ];

        $data = $this->http->post('/api/v1/numbers/purchase', $body);
        return PurchaseResult::fromArray($data ?? []);
    }
}
