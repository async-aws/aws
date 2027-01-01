<?php

namespace AsyncAws\Kms\Enum;

final class MessageType
{
    public const DIGEST = 'DIGEST';
    public const EXTERNAL_MU = 'EXTERNAL_MU';
    public const PRE_HASH = 'PRE_HASH';
    public const RAW = 'RAW';

    /**
     * @psalm-assert-if-true self::* $value
     */
    public static function exists(string $value): bool
    {
        return isset([
            self::DIGEST => true,
            self::EXTERNAL_MU => true,
            self::PRE_HASH => true,
            self::RAW => true,
        ][$value]);
    }
}
