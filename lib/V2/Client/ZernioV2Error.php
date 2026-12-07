<?php

namespace Zernio\V2\Client;

use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use Psr\Http\Message\ResponseInterface;
use Zernio\V2\ApiException;

class ZernioV2Error extends \RuntimeException
{
    private const CURL_TIMEOUT_ERRNO = 28;

    public readonly int $status;
    public readonly string $errorCode;
    public readonly string $type;
    public readonly ?string $requestId;
    public readonly bool $retryable;
    public readonly ?string $param;
    public readonly array $issues;
    public readonly ?array $accepted;
    public readonly ?array $details;
    public readonly ?string $docUrl;

    private function __construct(array $fields, ?\Throwable $previous = null)
    {
        parent::__construct($fields['message'], $fields['status'], $previous);
        $this->status = $fields['status'];
        $this->errorCode = $fields['code'];
        $this->type = $fields['type'];
        $this->requestId = $fields['requestId'] ?? null;
        $this->retryable = $fields['retryable'];
        $this->param = $fields['param'] ?? null;
        $this->issues = $fields['issues'] ?? [];
        $this->accepted = $fields['accepted'] ?? null;
        $this->details = $fields['details'] ?? null;
        $this->docUrl = $fields['docUrl'] ?? null;
    }

    public static function fromResponse(ResponseInterface $response, ?\Throwable $previous = null): self
    {
        $body = (string) $response->getBody();
        $headerRequestId = $response->getHeaderLine('x-request-id');
        return self::fromParts([
            'status' => $response->getStatusCode(),
            'reason' => $response->getReasonPhrase(),
            'body' => $body,
            'headerRequestId' => $headerRequestId === '' ? null : $headerRequestId,
        ], $previous);
    }

    public static function fromApiException(ApiException $exception): self
    {
        if ($exception->getCode() === 0) {
            return self::connectionFailure(['timedOut' => false, 'previous' => $exception]);
        }
        $body = $exception->getResponseBody();
        return self::fromParts([
            'status' => $exception->getCode(),
            'reason' => '',
            'body' => is_string($body) ? $body : json_encode($body),
            'headerRequestId' => self::requestIdHeader($exception->getResponseHeaders() ?? []),
        ], $exception);
    }

    public static function fromTransportFailure(RequestException|ConnectException $exception): self
    {
        $timedOut = ($exception->getHandlerContext()['errno'] ?? null) === self::CURL_TIMEOUT_ERRNO;
        return self::connectionFailure(['timedOut' => $timedOut, 'previous' => $exception]);
    }

    private static function connectionFailure(array $failure): self
    {
        $timedOut = $failure['timedOut'];
        return new self([
            'status' => 0,
            'code' => $timedOut ? 'timeout' : 'network_error',
            'type' => 'connection_error',
            'message' => $timedOut
                ? 'The request timed out before the API answered'
                : 'The API could not be reached: ' . $failure['previous']->getMessage(),
            'retryable' => false,
        ], $failure['previous']);
    }

    private static function fromParts(array $parts, ?\Throwable $previous): self
    {
        $decoded = json_decode($parts['body'], true);
        $envelope = is_array($decoded) && is_array($decoded['error'] ?? null) ? $decoded['error'] : null;
        $status = $parts['status'];
        if ($envelope === null || !is_string($envelope['code'] ?? null)) {
            $rawError = is_array($decoded) ? ($decoded['error'] ?? null) : null;
            return new self([
                'status' => $status,
                'code' => 'http_' . $status,
                'type' => 'api_error',
                'message' => is_string($rawError) ? $rawError : trim('HTTP ' . $status . ' ' . $parts['reason']),
                'retryable' => false,
                'requestId' => $parts['headerRequestId'],
            ], $previous);
        }
        return new self([
            'status' => $status,
            'code' => $envelope['code'],
            'type' => is_string($envelope['type'] ?? null) ? $envelope['type'] : 'api_error',
            'message' => is_string($envelope['message'] ?? null) ? $envelope['message'] : 'HTTP ' . $status,
            'retryable' => ($envelope['retryable'] ?? false) === true,
            'requestId' => is_string($envelope['requestId'] ?? null) ? $envelope['requestId'] : $parts['headerRequestId'],
            'param' => is_string($envelope['param'] ?? null) ? $envelope['param'] : null,
            'issues' => is_array($envelope['issues'] ?? null) ? $envelope['issues'] : [],
            'accepted' => is_array($envelope['accepted'] ?? null) ? $envelope['accepted'] : null,
            'details' => is_array($envelope['details'] ?? null) ? $envelope['details'] : null,
            'docUrl' => is_string($envelope['docUrl'] ?? null) ? $envelope['docUrl'] : null,
        ], $previous);
    }

    private static function requestIdHeader(array $headers): ?string
    {
        foreach ($headers as $name => $values) {
            if (strtolower((string) $name) === 'x-request-id') {
                $value = is_array($values) ? ($values[0] ?? null) : $values;
                return is_string($value) && $value !== '' ? $value : null;
            }
        }
        return null;
    }
}
