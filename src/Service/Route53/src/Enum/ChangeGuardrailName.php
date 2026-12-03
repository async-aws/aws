<?php

namespace AsyncAws\Route53\Enum;

final class ChangeGuardrailName
{
    public const ACTIVE_DELEGATION_CHECK = 'ACTIVE_DELEGATION_CHECK';
    public const ACTIVE_RECORD_CHECK = 'ACTIVE_RECORD_CHECK';
    public const ALIAS_TARGET_CHECK = 'ALIAS_TARGET_CHECK';
    public const NS_DELEGATION_AUTHORITY_CHECK = 'NS_DELEGATION_AUTHORITY_CHECK';
    public const NS_FORMAT_CHECK = 'NS_FORMAT_CHECK';
    public const NS_OCCLUSION_CHECK = 'NS_OCCLUSION_CHECK';
    public const UNKNOWN_TO_SDK = 'UNKNOWN_TO_SDK';

    /**
     * @psalm-assert-if-true self::* $value
     */
    public static function exists(string $value): bool
    {
        return isset([
            self::ACTIVE_DELEGATION_CHECK => true,
            self::ACTIVE_RECORD_CHECK => true,
            self::ALIAS_TARGET_CHECK => true,
            self::NS_DELEGATION_AUTHORITY_CHECK => true,
            self::NS_FORMAT_CHECK => true,
            self::NS_OCCLUSION_CHECK => true,
        ][$value]);
    }
}
