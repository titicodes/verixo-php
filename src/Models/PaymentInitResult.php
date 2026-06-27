<?php

declare(strict_types=1);

namespace Verixo\Models;

final class PaymentInitResult
{
    public function __construct(
        public readonly bool $success,
        public readonly string $provider,
        public readonly string $transactionId,
        /** Redirect URL for OPay / Flutterwave / Paystack checkout flows. */
        public readonly string $checkoutUrl,
        /** Client secret for Stripe embedded payment element. */
        public readonly string $clientSecret,
        public readonly string $reference,
        public readonly string $currency,
        public readonly float $localAmount,
        /** @var string[] */
        public readonly array $paymentMethods,
        public readonly string $errorMessage,
        /** USSD short code (OPay USSD flow). */
        public readonly string $ussdCode,
        public readonly string $bankCode,
        /** NGN virtual account number (Paystack DVA flow). */
        public readonly string $virtualAccountNumber,
        public readonly string $virtualAccountBank,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            success:              (bool)   ($data['success'] ?? false),
            provider:             (string) ($data['provider'] ?? ''),
            transactionId:        (string) ($data['transactionId'] ?? ''),
            checkoutUrl:          (string) ($data['checkoutUrl'] ?? ''),
            clientSecret:         (string) ($data['clientSecret'] ?? ''),
            reference:            (string) ($data['reference'] ?? ''),
            currency:             (string) ($data['currency'] ?? ''),
            localAmount:          (float)  ($data['localAmount'] ?? 0),
            paymentMethods:       (array)  ($data['paymentMethods'] ?? []),
            errorMessage:         (string) ($data['errorMessage'] ?? ''),
            ussdCode:             (string) ($data['ussdCode'] ?? ''),
            bankCode:             (string) ($data['bankCode'] ?? ''),
            virtualAccountNumber: (string) ($data['virtualAccountNumber'] ?? ''),
            virtualAccountBank:   (string) ($data['virtualAccountBank'] ?? ''),
        );
    }
}
