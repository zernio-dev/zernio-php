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
                    $status = $response->getStatusCode();
                    if ($status >= 200 && $status < 300) {
                        return $response;
                    }
                    throw ZernioV2Error::fromResponse($response);
                },
                static function ($reason) {
                    if ($reason instanceof RequestException && $reason->getResponse() !== null) {
                        throw ZernioV2Error::fromResponse($reason->getResponse(), $reason);
                    }
                    if ($reason instanceof ConnectException) {
                        throw ZernioV2Error::fromConnectException($reason);
                    }
                    return Create::rejectionFor($reason);
                }
            );
        };
    }
}
