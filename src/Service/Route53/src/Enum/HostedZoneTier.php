<?php

namespace AsyncAws\Route53\Enum;

final class HostedZoneTier
{
    public const ADVANCED = 'ADVANCED';
    public const STANDARD = 'STANDARD';
    public const UNKNOWN_TO_SDK = 'UNKNOWN_TO_SDK';

    /**
     * @psalm-assert-if-true self::* $value
     */
    public static function exists(string $value): bool
    {
        return isset([
            self::ADVANCED => true,
            self::STANDARD => true,
        ][$value]);
    }
}
