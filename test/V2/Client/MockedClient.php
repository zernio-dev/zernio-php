<?php

namespace Zernio\Test\V2\Client;

use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use Zernio\V2\Client\ZernioV2Client;

final class MockedClient
{
    public array $sent = [];
    public MockHandler $mock;
    public ZernioV2Client $client;

    public function __construct(array $responses, ?callable $innerMiddleware = null)
    {
        $this->mock = new MockHandler($responses);
        $inner = new HandlerStack($this->mock);
        if ($innerMiddleware !== null) {
            $inner->push($innerMiddleware);
        }
        $inner->push(Middleware::history($this->sent));
        $this->client = new ZernioV2Client(['apiKey' => 'sk_test', 'handler' => $inner]);
    }

    public function sentHeader(int $index, string $name): string
    {
        return $this->sent[$index]['request']->getHeaderLine($name);
    }
}
