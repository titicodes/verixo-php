<?php

declare(strict_types=1);

namespace Verixo\Resources;

use Verixo\Http\HttpClient;
use Verixo\Models\PaymentInitResult;

final class Payment
{
    public function __construct(private readonly HttpClient $http)
    {
    }

    /**
     * Initiate a wallet top-up payment. Response varies by provider:
     *
     *   OPay / Flutterwave / Paystack → redirect to $result->checkoutUrl
     *   Stripe                        → use $result->clientSecret with Stripe.js
     *   OPay USSD                     → display $result->ussdCode
     *   Paystack DVA                  → show $result->virtualAccountNumber
     *
     * @param array{
     *   creditPackId: string,
     *   usdAmount: float,
     *   creditsToAdd: int,
     *   currency: string,
     *   customerEmail: string,
     *   bonusCredits?: int,
     *   customerName?: string,
     *   customerPhone?: string,
     *   preferredProvider?: string,
     *   callbackUrl?: string,
     * } $params
     */
    public function initiate(array $params): PaymentInitResult
    {
        $data = $this->http->post('/api/v1/payment/initiate', $params);
        return PaymentInitResult::fromArray($data ?? []);
    }
}
