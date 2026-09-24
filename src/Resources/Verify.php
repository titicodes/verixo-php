<?php

declare(strict_types=1);

namespace Verixo\Resources;

use Verixo\Http\HttpClient;
use Verixo\Models\Verification;
use Verixo\Models\VerifySettings;

/**
 * Verify API -- send one-time codes to YOUR users (sign-up, login, 2FA) and check them.
 * With a vc_test_ key nothing is sent or charged and the code is always "123456".
 */
final class Verify
{
    public function __construct(private readonly HttpClient $http)
    {
    }

    /**
     * Send a code by SMS. $to is E.164, e.g. "+2348031234567". Pass your end
     * user's $ip to enable per-IP abuse limits.
     *
     * $v = $vc->verify->start('+2348031234567');
     */
    public function start(string $to, string $channel = 'sms', ?string $ip = null): Verification
    {
        $body = ['to' => $to, 'channel' => $channel];
        if ($ip !== null) {
            $body['ip'] = $ip;
        }
        return Verification::fromArray($this->http->post('/api/v1/verify/start', $body) ?? []);
    }

    /**
     * Check the code your user typed, by verification $id (or $to for the latest
     * pending code to that number). valid is true only when it matched.
     *
     * $r = $vc->verify->check('482913', id: $v->id);
     * if ($r->valid) { signIn($user); }
     */
    public function check(string $code, ?string $id = null, ?string $to = null): Verification
    {
        if ($id === null && $to === null) {
            throw new \InvalidArgumentException('verify->check needs id: or to:');
        }
        $body = ['code' => $code];
        if ($id !== null) {
            $body['id'] = $id;
        }
        if ($to !== null) {
            $body['to'] = $to;
        }
        return Verification::fromArray($this->http->post('/api/v1/verify/check', $body) ?? []);
    }

    public function get(string $id): Verification
    {
        return Verification::fromArray($this->http->get('/api/v1/verify/' . rawurlencode($id)) ?? []);
    }

    /**
     * @return array{items: Verification[], page: int, size: int, total: int}
     */
    public function list(?int $page = null, ?int $size = null): array
    {
        $query = http_build_query(array_filter(['page' => $page, 'size' => $size], static fn($v) => $v !== null));
        $data = $this->http->get('/api/v1/verify' . ($query !== '' ? "?{$query}" : '')) ?? [];

        $items = array_map(
            static fn(array $v) => Verification::fromArray($v),
            is_array($data['items'] ?? null) ? $data['items'] : [],
        );

        return [
            'items' => $items,
            'page'  => (int) ($data['page'] ?? 0),
            'size'  => (int) ($data['size'] ?? count($items)),
            'total' => (int) ($data['total'] ?? count($items)),
        ];
    }

    public function settings(): VerifySettings
    {
        return VerifySettings::fromArray($this->http->get('/api/v1/verify/settings') ?? []);
    }

    /**
     * Update only the fields you pass.
     *
     * @param string[]|null $allowedCountries
     */
    public function updateSettings(
        ?string $brandName = null,
        ?array $allowedCountries = null,
        ?int $codeLength = null,
        ?int $ttlSeconds = null,
    ): VerifySettings {
        $body = array_filter([
            'brandName'        => $brandName,
            'allowedCountries' => $allowedCountries,
            'codeLength'       => $codeLength,
            'ttlSeconds'       => $ttlSeconds,
        ], static fn($v) => $v !== null);
        return VerifySettings::fromArray($this->http->put('/api/v1/verify/settings', $body) ?? []);
    }
}
