<?php

namespace Zernio\V2\Client;

final class Pages
{
    public static function items(callable $fetchPage, ?string $firstCursor = null): \Generator
    {
        $cursor = $firstCursor;
        $sentCursors = [];
        while (true) {
            $page = $fetchPage($cursor);
            foreach (self::field($page, 'data') ?? [] as $item) {
                yield $item;
            }
            $pagination = self::field($page, 'pagination');
            $nextCursor = self::field($pagination, 'nextCursor');
            if (self::field($pagination, 'hasMore') !== true || !is_string($nextCursor) || $nextCursor === '') {
                return;
            }
            if ($nextCursor === $cursor || isset($sentCursors[$nextCursor])) {
                throw new \UnexpectedValueException("The API answered a cursor it was already sent ({$nextCursor}); stopping to avoid an endless loop.");
            }
            if ($cursor !== null) {
                $sentCursors[$cursor] = true;
            }
            $cursor = $nextCursor;
        }
    }

    private static function field(mixed $source, string $name): mixed
    {
        if (is_array($source)) {
            return $source[$name] ?? null;
        }
        $getter = 'get' . ucfirst($name);
        if (is_object($source) && method_exists($source, $getter)) {
            return $source->{$getter}();
        }
        return null;
    }
}
