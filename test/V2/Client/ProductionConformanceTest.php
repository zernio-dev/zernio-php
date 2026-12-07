<?php

namespace Zernio\Test\V2\Client;

use PHPUnit\Framework\TestCase;
use Zernio\V2\Api\AccountsApi;
use Zernio\V2\Client\ZernioV2Client;
use Zernio\V2\Client\ZernioV2Error;

final class ProductionConformanceTest extends TestCase
{
    private ZernioV2Client $client;

    protected function setUp(): void
    {
        $apiKey = getenv('ZERNIO_V2_API_KEY');
        if (!is_string($apiKey) || $apiKey === '') {
            $this->markTestSkipped('ZERNIO_V2_API_KEY is not set');
        }
        $this->client = new ZernioV2Client(['apiKey' => $apiKey]);
    }

    public function testListAccountsWithLimitTwo(): void
    {
        $page = $this->client->api(AccountsApi::class)->listAccounts(limit: 2);
        $this->assertLessThanOrEqual(2, count($page->getData()));
        $this->assertIsBool($page->getPagination()->getHasMore());
    }

    public function testCursorWalkOfTwoPagesHasNoOverlap(): void
    {
        $accounts = $this->client->api(AccountsApi::class);
        $first = $accounts->listAccounts(limit: 1);
        if ($first->getPagination()->getHasMore() !== true) {
            $this->markTestSkipped('the key sees a single page of accounts');
        }
        $second = $accounts->listAccounts(limit: 1, cursor: $first->getPagination()->getNextCursor());
        $firstIds = array_map(static fn ($account) => $account->getId(), $first->getData());
        $secondIds = array_map(static fn ($account) => $account->getId(), $second->getData());
        $this->assertNotEmpty($secondIds);
        $this->assertSame([], array_intersect($firstIds, $secondIds));
    }

    public function testUnknownQueryFieldIsATyped400WithRequestId(): void
    {
        try {
            $this->client->httpClient()->request('GET', ZernioV2Client::DEFAULT_BASE_URL . '/accounts', ['query' => ['limit' => 1, 'notAField' => 'x']]);
            $this->fail('expected ZernioV2Error');
        } catch (ZernioV2Error $error) {
            $this->assertSame(400, $error->status);
            $this->assertNotSame('', $error->errorCode);
            $this->assertStringStartsNotWith('http_', $error->errorCode);
            $this->assertNotNull($error->requestId);
            $this->assertFalse($error->retryable);
        }
    }
}
