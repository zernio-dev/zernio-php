<?php

namespace Zernio\V2\Client;

final class Operations
{
    private static ?array $byMethod = null;

    public static function find(string $method, string $path): ?array
    {
        foreach (self::byMethod()[strtoupper($method)] ?? [] as [$pattern, $operation]) {
            if (preg_match($pattern, $path) === 1) {
                return $operation;
            }
        }
        return null;
    }

    private static function byMethod(): array
    {
        if (self::$byMethod !== null) {
            return self::$byMethod;
        }
        $grouped = [];
        foreach (OperationTable::OPERATIONS as $operation) {
            $grouped[$operation['method']][] = $operation;
        }
        foreach ($grouped as $method => $operations) {
            usort($operations, static fn (array $a, array $b) => self::templateCount($a['path']) <=> self::templateCount($b['path']));
            $grouped[$method] = array_map(static fn (array $operation) => [self::pattern($operation['path']), $operation], $operations);
        }
        return self::$byMethod = $grouped;
    }

    private static function templateCount(string $path): int
    {
        return substr_count($path, '{');
    }

    private static function pattern(string $path): string
    {
        $quoted = preg_quote($path, '#');
        return '#^' . preg_replace('#\\\\\{[^/]+?\\\\\}#', '[^/]+', $quoted) . '$#';
    }
}
