<?php

namespace AsyncAws\Ec2\Enum;

final class MultiAzConfigurationType
{
    public const MULTI_AZ_1 = 'multi-az-1';
    public const UNKNOWN_TO_SDK = 'UNKNOWN_TO_SDK';

    /**
     * @psalm-assert-if-true self::* $value
     */
    public static function exists(string $value): bool
    {
        return isset([
            self::MULTI_AZ_1 => true,
        ][$value]);
    }
}
