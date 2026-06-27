<?php

declare(strict_types=1);

namespace Verixo\Resources;

use Verixo\Http\HttpClient;
use Verixo\Models\WalletBalance;
use Verixo\Models\WalletTransaction;

final class Wallet
{
    public function __construct(private readonly HttpClient $http)
    {
    }

    /**
     * Return the authenticated user's current balance and today's auto-refund count.
     */
    public function balance(): WalletBalance
    {
        $data = $this->http->get('/api/v1/wallet/balance');
        return WalletBalance::fromArray($data ?? []);
    }

    /**
     * List wallet transactions (credits, debits, refunds) for the authenticated user.
     *
     * $result = $vc->wallet->transactions(page: 0, size: 20);
     * foreach ($result['transactions'] as $tx) {
     *     echo "{$tx->type} {$tx->amountUsd}\n";
     * }
     *
     * @return array{transactions: WalletTransaction[], total: int, page: int, size: int}
     */
    public function transactions(int $page = 0, int $size = 20): array
    {
        $query = http_build_query(['page' => $page, 'size' => $size]);
        $data  = $this->http->get("/api/v1/wallet/transactions?{$query}") ?? [];

        $txs = array_map(
            static fn(array $t) => WalletTransaction::fromArray($t),
            $data['transactions'] ?? [],
        );

        return [
            'transactions' => $txs,
            'total'        => (int) ($data['total'] ?? count($txs)),
            'page'         => (int) ($data['page'] ?? $page),
            'size'         => (int) ($data['size'] ?? $size),
        ];
    }
}
