<?php

namespace Zernio\V2\Client;

use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Promise\Create;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

final class ErrorConversion
{
    public function __invoke(callable $handler): callable
    {
        return static function (RequestInterface $request, array $options) use ($handler) {
            return $handler($request, $options)->then(
                static function (ResponseInterface $response) {
                    if (self::passesThrough($response)) {
                        return $response;
                    }
                    throw ZernioV2Error::fromResponse($response);
                },
                static function ($reason) {
                    if ($reason instanceof RequestException && self::isErrorResponse($reason->getResponse())) {
                        throw ZernioV2Error::fromResponse($reason->getResponse(), $reason);
                    }
                    if ($reason instanceof RequestException || $reason instanceof ConnectException) {
                        throw ZernioV2Error::fromTransportFailure($reason);
                    }
                    return Create::rejectionFor($reason);
                }
            );
        };
    }

    private static function passesThrough(ResponseInterface $response): bool
    {
        $status = $response->getStatusCode();
        $isRedirect = $status >= 300 && $status < 400 && $response->hasHeader('Location');
        return ($status >= 200 && $status < 300) || $isRedirect;
    }

    private static function isErrorResponse(?ResponseInterface $response): bool
    {
        return $response !== null && !self::passesThrough($response);
    }
}
