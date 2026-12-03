<?php

namespace AsyncAws\Athena\Enum;

final class CompatibilityStatus
{
    public const FAILED = 'FAILED';
    public const SUCCEEDED = 'SUCCEEDED';
    public const UNKNOWN_TO_SDK = 'UNKNOWN_TO_SDK';

    /**
     * @psalm-assert-if-true self::* $value
     */
    public static function exists(string $value): bool
    {
        return isset([
            self::FAILED => true,
            self::SUCCEEDED => true,
        ][$value]);
    }
}
