<?php

namespace Zernio\Test\Api;

use PHPUnit\Framework\TestCase;
use Zernio\Configuration;

final class UserAgentTest extends TestCase
{
    public function testDefaultUserAgentIdentifiesTheSdk(): void
    {
        $userAgent = (new Configuration())->getUserAgent();
        $this->assertStringStartsWith('zernio-php/', $userAgent);
        $this->assertStringNotContainsString('(v2)', $userAgent);
    }

    public function testExplicitUserAgentIsKept(): void
    {
        $config = (new Configuration())->setUserAgent('my-app/1.0');
        $this->assertSame('my-app/1.0', $config->getUserAgent());
    }
}
