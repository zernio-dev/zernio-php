<?php

namespace Zernio\Test\V2\Client;

use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Zernio\V2\Api\AccountsApi;

final class RequestDefaultsTest extends TestCase
{
    private const UUID_V4 = '/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/';

    public function testOperationThatRequiresIdempotencyGetsAGeneratedKey(): void
    {
        $mocked = new MockedClient([new Response(202, [], '{"id":"job_1"}')]);
        $mocked->client->api(AccountsApi::class)->deleteAccount('acc_1');
        $this->assertCount(1, $mocked->sent);
        $this->assertMatchesRegularExpression(self::UUID_V4, $mocked->sentHeader(0, 'Idempotency-Key'));
        $this->assertSame('/v2/accounts/acc_1', $mocked->sent[0]['request']->getUri()->getPath());
    }

    public function testEachCallGetsItsOwnKey(): void
    {
        $mocked = new MockedClient([new Response(202, [], '{}'), new Response(202, [], '{}')]);
        $accounts = $mocked->client->api(AccountsApi::class);
        $accounts->deleteAccount('acc_1');
        $accounts->deleteAccount('acc_1');
        $this->assertNotSame($mocked->sentHeader(0, 'Idempotency-Key'), $mocked->sentHeader(1, 'Idempotency-Key'));
    }

    public function testEveryRetryOfOneCallReusesTheSameKey(): void
    {
        $retryOn503 = Middleware::retry(
            static fn (int $retries, RequestInterface $request, ?ResponseInterface $response = null) => $retries < 2 && $response !== null && $response->getStatusCode() === 503,
            static fn () => 0
        );
        $mocked = new MockedClient([new Response(503), new Response(503), new Response(202, [], '{}')], $retryOn503);
        $mocked->client->api(AccountsApi::class)->deleteAccount('acc_1');
        $this->assertCount(3, $mocked->sent);
        $key = $mocked->sentHeader(0, 'Idempotency-Key');
        $this->assertMatchesRegularExpression(self::UUID_V4, $key);
        $this->assertSame($key, $mocked->sentHeader(1, 'Idempotency-Key'));
        $this->assertSame($key, $mocked->sentHeader(2, 'Idempotency-Key'));
    }

    public function testCallerKeyWins(): void
    {
        $mocked = new MockedClient([new Response(202, [], '{}')]);
        $mocked->client->api(AccountsApi::class)->deleteAccount('acc_1', null, 'my-key-1');
        $this->assertSame('my-key-1', $mocked->sentHeader(0, 'Idempotency-Key'));
    }

    public function testOperationWithoutIdempotencyGetsNoKey(): void
    {
        $mocked = new MockedClient([new Response(200, [], '{"data":[],"pagination":{"nextCursor":null,"hasMore":false}}')]);
        $mocked->client->api(AccountsApi::class)->listAccounts(limit: 2);
        $this->assertFalse($mocked->sent[0]['request']->hasHeader('Idempotency-Key'));
    }

    public function testLiteralPathIsNotMistakenForATemplatedOne(): void
    {
        $mocked = new MockedClient([new Response(200, [], '{}')]);
        $mocked->client->httpClient()->request('POST', 'https://api.zernio.com/v2/posts/validations', ['json' => []]);
        $this->assertFalse($mocked->sent[0]['request']->hasHeader('Idempotency-Key'));
    }

    public function testRawRequestsThroughTheClientGetKeysToo(): void
    {
        $mocked = new MockedClient([new Response(201, [], '{}')]);
        $mocked->client->httpClient()->request('POST', 'https://api.zernio.com/v2/posts', ['json' => []]);
        $this->assertMatchesRegularExpression(self::UUID_V4, $mocked->sentHeader(0, 'Idempotency-Key'));
    }

    public function testUserAgentAndBearerKey(): void
    {
        $mocked = new MockedClient([new Response(200, [], '{"data":[],"pagination":{"nextCursor":null,"hasMore":false}}')]);
        $mocked->client->api(AccountsApi::class)->listAccounts();
        $this->assertMatchesRegularExpression('#^zernio-php/[^ ]+ \(v2\)$#', $mocked->sentHeader(0, 'User-Agent'));
        $this->assertSame('Bearer sk_test', $mocked->sentHeader(0, 'Authorization'));
        $this->assertSame('https://api.zernio.com/v2/accounts?limit=50', (string) $mocked->sent[0]['request']->getUri());
    }

    public function testDefaultTimeoutIsSixtySeconds(): void
    {
        $mocked = new MockedClient([new Response(200, [], '{"data":[],"pagination":{"nextCursor":null,"hasMore":false}}')]);
        $mocked->client->api(AccountsApi::class)->listAccounts();
        $this->assertSame(60, $mocked->sent[0]['options']['timeout']);
    }
}
