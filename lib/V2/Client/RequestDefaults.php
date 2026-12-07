<?php

namespace Zernio\V2\Client;

use Psr\Http\Message\RequestInterface;

final class RequestDefaults
{
    private string $apiKey;
    private string $userAgent;
    private string $basePath;

    public function __construct(array $settings)
    {
        $this->apiKey = $settings['apiKey'];
        $this->userAgent = $settings['userAgent'];
        $this->basePath = rtrim($settings['basePath'], '/');
    }

    public function __invoke(callable $handler): callable
    {
        return function (RequestInterface $request, array $options) use ($handler) {
            return $handler($this->prepare($request), $options);
        };
    }

    private function prepare(RequestInterface $request): RequestInterface
    {
        $request = $request->withHeader('User-Agent', $this->userAgent);
        if (!$request->hasHeader('Authorization')) {
            $request = $request->withHeader('Authorization', 'Bearer ' . $this->apiKey);
        }
        if ($request->hasHeader('Idempotency-Key') || !$this->requiresIdempotencyKey($request)) {
            return $request;
        }
        return $request->withHeader('Idempotency-Key', self::uuidV4());
    }

    private function requiresIdempotencyKey(RequestInterface $request): bool
    {
        $path = $request->getUri()->getPath();
        if ($this->basePath !== '' && str_starts_with($path, $this->basePath . '/')) {
            $path = substr($path, strlen($this->basePath));
        }
        $operation = Operations::find($request->getMethod(), $path);
        return $operation !== null && $operation['idempotencyRequired'];
    }

    private static function uuidV4(): string
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
        $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
    }
}
