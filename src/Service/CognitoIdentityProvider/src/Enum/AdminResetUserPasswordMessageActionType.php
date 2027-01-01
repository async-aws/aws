<?php

namespace AsyncAws\CognitoIdentityProvider\Enum;

final class AdminResetUserPasswordMessageActionType
{
    public const SEND = 'SEND';
    public const SUPPRESS = 'SUPPRESS';

    /**
     * @psalm-assert-if-true self::* $value
     */
    public static function exists(string $value): bool
    {
        return isset([
            self::SEND => true,
            self::SUPPRESS => true,
        ][$value]);
    }
}
