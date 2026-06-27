<?php

declare(strict_types=1);

namespace Verixo\Resources;

use Verixo\Http\HttpClient;
use Verixo\Models\CallPlanSubscription;
use Verixo\Models\SpecialPackageOrder;

final class CallPlans
{
    public function __construct(private readonly HttpClient $http)
    {
    }

    // ─── Call Plans ──────────────────────────────────────────────────────────

    /**
     * List all available call plan tiers with pricing.
     * No authentication required — safe to call before purchase.
     *
     * Premium plans cap high-cost destinations (NG/GH/KE) to a disclosed
     * minute bucket. See `highCostMinutes` on each plan.
     *
     * @return array<int, array<string, mixed>>
     */
    public function list(): array
    {
        return $this->http->get('/api/v1/call-plans') ?? [];
    }

    /**
     * Subscribe to a call plan. Debits your wallet.
     *
     * $sub = $vc->callPlans->subscribe('STANDARD');
     */
    public function subscribe(
        string $tier,
        string $paymentProvider = 'STRIPE',
        string $paymentReference = '',
    ): CallPlanSubscription {
        $data = $this->http->post('/api/v1/call-plans/subscribe', [
            'tier'             => $tier,
            'paymentProvider'  => $paymentProvider,
            'paymentReference' => $paymentReference,
        ]);
        return CallPlanSubscription::fromArray($data ?? []);
    }

    /**
     * Get the authenticated user's active call plan subscription, or null if none.
     */
    public function current(): ?CallPlanSubscription
    {
        try {
            $data = $this->http->get('/api/v1/call-plans/my');
            return $data !== null ? CallPlanSubscription::fromArray($data) : null;
        } catch (\Verixo\Exception\VerixoException $e) {
            if (in_array($e->getCode(), [204, 404], true)) {
                return null;
            }
            throw $e;
        }
    }

    /**
     * List all call plan subscription history for the authenticated user.
     *
     * @return CallPlanSubscription[]
     */
    public function history(): array
    {
        $data = $this->http->get('/api/v1/call-plans/history');
        return array_map(
            static fn(array $s) => CallPlanSubscription::fromArray($s),
            $data ?? [],
        );
    }

    /**
     * Cancel the active call plan subscription immediately.
     */
    public function cancel(): void
    {
        $this->http->delete('/api/v1/call-plans/my');
    }

    // ─── Special / Bundle Packages ───────────────────────────────────────────

    /**
     * List all available bundle packages (STARTER, BUSINESS, DEVELOPER, etc.).
     * No authentication required.
     *
     * @return array<int, array<string, mixed>>
     */
    public function listBundles(): array
    {
        return $this->http->get('/api/v1/special-packages') ?? [];
    }

    /**
     * Purchase a bundle package. Fans out async provisioning events via Kafka.
     * Poll myBundles() to track provisioning completion.
     *
     * $order = $vc->callPlans->purchaseBundle('STARTER_BUNDLE');
     * echo $order->status; // "PROCESSING"
     */
    public function purchaseBundle(
        string $packageType,
        string $paymentProvider = 'STRIPE',
        string $paymentReference = '',
    ): SpecialPackageOrder {
        $data = $this->http->post('/api/v1/special-packages/purchase', [
            'packageType'      => $packageType,
            'paymentProvider'  => $paymentProvider,
            'paymentReference' => $paymentReference,
        ]);
        return SpecialPackageOrder::fromArray($data ?? []);
    }

    /**
     * List all bundle purchases for the authenticated user.
     *
     * @return SpecialPackageOrder[]
     */
    public function myBundles(): array
    {
        $data = $this->http->get('/api/v1/special-packages/my');
        return array_map(
            static fn(array $o) => SpecialPackageOrder::fromArray($o),
            $data ?? [],
        );
    }
}
