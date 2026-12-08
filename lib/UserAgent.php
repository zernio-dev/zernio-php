<?php

namespace Zernio;

use Composer\InstalledVersions;

/**
 * Default User-Agent for the v1 client.
 *
 * Hand-written (the generator does not produce this file). The generated
 * Configuration constructor calls it via scripts/patch-v1-user-agent.py,
 * which the Regenerate workflow runs after every generation.
 */
final class UserAgent
{
    public const PACKAGE_NAME = 'zernio-dev/zernio-php';

    public static function get(): string
    {
        return 'zernio-php/' . self::packageVersion();
    }

    private static function packageVersion(): string
    {
        if (!class_exists(InstalledVersions::class) || !InstalledVersions::isInstalled(self::PACKAGE_NAME)) {
            return 'unknown';
        }
        return ltrim(InstalledVersions::getPrettyVersion(self::PACKAGE_NAME) ?? 'unknown', 'v');
    }
}
