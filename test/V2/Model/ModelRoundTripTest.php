<?php

namespace Zernio\Test\V2\Model;

use PHPUnit\Framework\TestCase;
use Zernio\V2\Model;
use Zernio\V2\ObjectSerializer;

final class ModelRoundTripTest extends TestCase
{
    /** @dataProvider payloads */
    public function testRoundTrip(string $class, array $payload): void
    {
        $json = json_encode($payload, JSON_THROW_ON_ERROR);
        $model = ObjectSerializer::deserialize($json, $class);
        $result = ObjectSerializer::sanitizeForSerialization($model);
        $this->assertSame($payload, json_decode(json_encode($result, JSON_THROW_ON_ERROR), true));
    }

    public static function payloads(): iterable
    {
        $post = [
            'platform' => 'facebook', 'platformPostId' => '10_20', 'pageId' => '10',
            'isDarkPost' => true, 'adId' => null, 'accountId' => null,
            'facebookAccountId' => 'acc_1', 'platformAdAccountIds' => ['act_42'],
            'firstSeenAt' => '2026-01-03T00:00:00Z', 'lastActivityAt' => '2026-01-04T00:00:00Z',
        ];
        yield [Model\DiscoveredDarkPost::class, $post];
        foreach ([Model\AdDarkPostAnswer::class, Model\GetAd200Response::class] as $class) {
            yield [$class, ['ad' => null, 'darkPost' => $post]];
        }
        yield [Model\ConversionDeliveredWebhookData::class, ['error' => null]];
        yield [Model\AdAccountAdRequest::class, ['imageUrl' => 'https://example.org/a.png']];
        foreach ([false, true, 0, 1] as $value) {
            yield [Model\AdAccountAdRequest::class, ['advantageAudience' => $value]];
        }
        yield [Model\AdAccountMessagingAdRequest::class, ['startDate' => '2026-01-03']];
        yield [Model\AdAccountCreativeTestRequest::class, ['budget' => ['daily' => 12.5]]];
        yield [Model\AdAccountCreativeTestRequest::class, ['budget' => ['lifetimePercentage' => 10]]];
        yield [Model\OrganizationConnection::class, ['setup' => [
            'type' => 'microsoft_admin_consent', 'adminConsentUrl' => null,
            'applicationPermissions' => ['Mail.Read'],
        ]]];
    }
}
