<?php

namespace Zernio\Test\V2\Model;

use PHPUnit\Framework\TestCase;
use Zernio\V2\Model\CreateAdAccountExtensionAssetsRequestOneOf2AssetsInner;
use Zernio\V2\Model\GoogleStructuredSnippetHeader;
use Zernio\V2\ObjectSerializer;

final class GoogleStructuredSnippetHeaderTest extends TestCase
{
    public function testAllHeaderLabelsRoundTripUnchanged(): void
    {
        $spec = file_get_contents(__DIR__ . '/../../../openapi-v2.sdk.json');
        $labels = json_decode($spec, true, 512, JSON_THROW_ON_ERROR)
            ['components']['schemas']['GoogleStructuredSnippetHeader']['enum'];

        $constants = (new \ReflectionClass(GoogleStructuredSnippetHeader::class))->getConstants();
        $this->assertSame($labels, array_values($constants));
        $this->assertSame($labels, GoogleStructuredSnippetHeader::getAllowableEnumValues());

        foreach ($labels as $label) {
            $asset = ObjectSerializer::deserialize(
                (object) ['header' => $label, 'values' => ['a', 'b', 'c']],
                CreateAdAccountExtensionAssetsRequestOneOf2AssetsInner::class
            );
            $this->assertSame($label, ObjectSerializer::sanitizeForSerialization($asset)->header);
        }
    }
}
