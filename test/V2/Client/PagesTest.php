<?php

namespace Zernio\Test\V2\Client;

use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Zernio\V2\Api\AccountsApi;
use Zernio\V2\Client\Pages;

final class PagesTest extends TestCase
{
    public function testFollowsNextCursorWhileHasMore(): void
    {
        $mocked = new MockedClient([
            new Response(200, [], '{"data":[{"id":"a1"},{"id":"a2"}],"pagination":{"nextCursor":"c2","hasMore":true}}'),
            new Response(200, [], '{"data":[{"id":"a3"}],"pagination":{"nextCursor":null,"hasMore":false}}'),
        ]);
        $accounts = $mocked->client->api(AccountsApi::class);
        $ids = [];
        foreach (Pages::items(fn (?string $cursor) => $accounts->listAccounts(limit: 2, cursor: $cursor)) as $account) {
            $ids[] = $account->getId();
        }
        $this->assertSame(['a1', 'a2', 'a3'], $ids);
        $this->assertSame('limit=2', $mocked->sent[0]['request']->getUri()->getQuery());
        $this->assertSame('limit=2&cursor=c2', $mocked->sent[1]['request']->getUri()->getQuery());
    }

    public function testStopsWhenTheApiRepeatsACursor(): void
    {
        $page = ['data' => [1], 'pagination' => ['nextCursor' => 'same', 'hasMore' => true]];
        $this->expectException(\UnexpectedValueException::class);
        iterator_to_array(Pages::items(static fn (?string $cursor) => $page), false);
    }

    public function testStopsWhenHasMoreIsFalseEvenWithACursor(): void
    {
        $page = ['data' => [1, 2], 'pagination' => ['nextCursor' => 'next', 'hasMore' => false]];
        $this->assertSame([1, 2], iterator_to_array(Pages::items(static fn (?string $cursor) => $page), false));
    }

    public function testItemsKeepEveryPageWhenCollectedWithKeys(): void
    {
        $pages = [
            null => ['data' => ['a', 'b'], 'pagination' => ['nextCursor' => 'c2', 'hasMore' => true]],
            'c2' => ['data' => ['c'], 'pagination' => ['nextCursor' => null, 'hasMore' => false]],
        ];
        $this->assertSame(['a', 'b', 'c'], iterator_to_array(Pages::items(static fn (?string $cursor) => $pages[$cursor ?? ''])));
    }
}
