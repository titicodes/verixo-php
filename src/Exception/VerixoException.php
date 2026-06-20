<?php

declare(strict_types=1);

namespace Verixo\Exception;

use Exception;
use Throwable;

/**
 * Thrown for any non-2xx response from the Verixo API. status is always present;
 * errorCode/detail are populated when the gateway returns a JSON error body (most do) --
 * a small number of paths (e.g. an invalid API key rejected before reaching a
 * controller) return an empty body, in which case only status and a generic
 * message are available.
 */
final class VerixoException extends Exception
{
    private const STATUS_FALLBACKS = [
        401 => 'Missing or invalid API key.',
        402 => 'Insufficient wallet balance.',
        403 => "You don't have access to this resource.",
        404 => 'Not found.',
        408 => 'Request timed out.',
        422 => 'The request did not meet a required condition (e.g. minScore).',
        429 => 'Rate limit exceeded.',
    ];

    public readonly int $status;
    public readonly ?string $errorCode;
    public readonly ?string $detail;
    public readonly mixed $raw;

    public function __construct(string $message, int $status, ?string $errorCode = null, ?string $detail = null, mixed $raw = null, ?Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
        $this->status = $status;
        $this->errorCode = $errorCode;
        $this->detail = $detail;
        $this->raw = $raw;
    }

    public static function fromResponse(int $status, string $body): self
    {
        $decoded = json_decode($body, true);
        $decoded = is_array($decoded) ? $decoded : [];

        $detail = $decoded['detail'] ?? $decoded['error'] ?? $decoded['message'] ?? null;
        $errorCode = $decoded['grpcCode'] ?? $decoded['code'] ?? null;
        $message = $detail ?? self::STATUS_FALLBACKS[$status] ?? "Request failed with status {$status}";

        return new self($message, $status, $errorCode, $detail, $decoded);
    }
}
