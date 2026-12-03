<?php

namespace AsyncAws\Route53\Enum;

final class FeatureStatus
{
    public const DISABLED = 'DISABLED';
    public const DISABLING = 'DISABLING';
    public const ENABLED = 'ENABLED';
    public const ENABLING = 'ENABLING';
    public const UNKNOWN_TO_SDK = 'UNKNOWN_TO_SDK';

    /**
     * @psalm-assert-if-true self::* $value
     */
    public static function exists(string $value): bool
    {
        return isset([
            self::DISABLED => true,
            self::DISABLING => true,
            self::ENABLED => true,
            self::ENABLING => true,
        ][$value]);
    }
}
