<?php

declare(strict_types=1);

namespace Verixo;

use Verixo\Http\HttpClient;
use Verixo\Models\OtpPush;
use Verixo\Resources\Analytics;
use Verixo\Resources\CallPlans;
use Verixo\Resources\ESim;
use Verixo\Resources\Numbers;
use Verixo\Resources\Payment;
use Verixo\Resources\Sessions;
use Verixo\Resources\Verify;
use Verixo\Resources\Wallet;

final class Client
{
    private readonly HttpClient $http;

    public readonly Numbers $numbers;
    public readonly Sessions $sessions;
    public readonly Analytics $analytics;
    public readonly ESim $esim;
    public readonly CallPlans $callPlans;
    public readonly Payment $payment;
    public readonly Wallet $wallet;
    public readonly Verify $verify;

    public function __construct(string $apiKey, ?string $baseUrl = null, int $timeout = 30)
    {
        $this->http = new HttpClient($apiKey, $baseUrl, $timeout);
        $this->numbers = new Numbers($this->http);
        $this->sessions = new Sessions($this->http);
        $this->analytics = new Analytics($this->http);
        $this->esim = new ESim($this->http);
        $this->callPlans = new CallPlans($this->http);
        $this->payment = new Payment($this->http);
        $this->wallet = new Wallet($this->http);
        $this->verify = new Verify($this->http);
    }

    /**
     * Blocks until the OTP for a session arrives in real time, instead of polling
     * Sessions::waitForOtp(). Returns the push, or null if timeoutSeconds elapses first.
     *
     * $session = $vc->numbers->purchase(['serviceSlug' => 'whatsapp', 'countryCode' => 'NG']);
     * $vc->subscribe($session->sessionToken, function (OtpPush $push) {
     *     echo "OTP: {$push->otp} in {$push->latencyMs}ms\n";
     * });
     */
    public function subscribe(string $sessionToken, callable $onOtp, int $timeoutSeconds = 90): ?OtpPush
    {
        return Subscribe::run($this->http, $sessionToken, $onOtp, $timeoutSeconds);
    }
}
