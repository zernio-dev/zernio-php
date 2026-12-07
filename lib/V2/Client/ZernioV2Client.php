<?php

namespace Zernio\V2\Client;

use Composer\InstalledVersions;
use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\HandlerStack;
use Zernio\V2\Configuration;

final class ZernioV2Client
{
    public const DEFAULT_BASE_URL = 'https://api.zernio.com/v2';
    public const DEFAULT_TIMEOUT_SECONDS = 60;
    public const PACKAGE_NAME = 'zernio-dev/zernio-php';

    private Configuration $configuration;
    private ClientInterface $httpClient;

    public function __construct(array $options)
    {
        $apiKey = $options['apiKey'] ?? '';
        if (!is_string($apiKey) || $apiKey === '') {
            throw new \InvalidArgumentException('ZernioV2Client needs an apiKey option.');
        }
        $baseUrl = rtrim($options['baseUrl'] ?? self::DEFAULT_BASE_URL, '/');
        $userAgent = self::userAgent();
        $this->configuration = (new Configuration())
            ->setHost($baseUrl)
            ->setAccessToken($apiKey)
            ->setUserAgent($userAgent);
        $stack = HandlerStack::create($options['handler'] ?? null);
        $stack->push(new ErrorConversion(), 'zernio_v2_errors');
        $stack->push(new RequestDefaults([
            'apiKey' => $apiKey,
            'userAgent' => $userAgent,
            'basePath' => (string) parse_url($baseUrl, PHP_URL_PATH),
        ]), 'zernio_v2_request_defaults');
        $this->httpClient = new Client([
            'handler' => $stack,
            'timeout' => $options['timeout'] ?? self::DEFAULT_TIMEOUT_SECONDS,
        ]);
    }

    public function api(string $apiClass): object
    {
        return new $apiClass($this->httpClient, $this->configuration);
    }

    public function httpClient(): ClientInterface
    {
        return $this->httpClient;
    }

    public function configuration(): Configuration
    {
        return $this->configuration;
    }

    public static function userAgent(): string
    {
        return 'zernio-php/' . self::packageVersion() . ' (v2)';
    }

    private static function packageVersion(): string
    {
        if (!class_exists(InstalledVersions::class) || !InstalledVersions::isInstalled(self::PACKAGE_NAME)) {
            return 'unknown';
        }
        return ltrim(InstalledVersions::getPrettyVersion(self::PACKAGE_NAME) ?? 'unknown', 'v');
    }
}
