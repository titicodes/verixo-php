<?php

declare(strict_types=1);

// Run against a local dev gateway:
//   VC_API_KEY=<your JWT or vc_test_/vc_live_ key> php examples/quickstart.php

require __DIR__ . '/../vendor/autoload.php';

use Verixo\Client;
use Verixo\Models\OtpPush;

$apiKey = getenv('VC_API_KEY');
if ($apiKey === false || $apiKey === '') {
    fwrite(STDERR, "Set VC_API_KEY first.\n");
    exit(1);
}

$vc = new Client($apiKey, getenv('VC_BASE_URL') ?: 'http://localhost:8080', timeout: 60);

$result = $vc->numbers->search(['serviceSlug' => 'whatsapp', 'countryCode' => 'NG', 'minScore' => 0, 'limit' => 5]);
$topScore = $result->numbers[0]->healthScore ?? null;
echo 'Found ' . count($result->numbers) . " numbers, top score: {$topScore}\n";

$session = $vc->numbers->purchase(['serviceSlug' => 'whatsapp', 'countryCode' => 'NG', 'testMode' => true]);
echo "Purchased {$session->e164Number}, session {$session->sessionToken}\n";

$push = $vc->subscribe($session->sessionToken, function (OtpPush $push) {
    echo "OTP: {$push->otp} in {$push->latencyMs}ms\n";
}, timeoutSeconds: 15);

if ($push === null) {
    echo "No push arrived within 15s -- falling back to sessions->get()\n";
    $status = $vc->sessions->get($session->sessionToken);
    echo "Session status: {$status->status}, otpCode: {$status->otpCode}\n";
}
