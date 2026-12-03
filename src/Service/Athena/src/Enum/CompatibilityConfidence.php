<?php

namespace AsyncAws\Athena\Enum;

final class CompatibilityConfidence
{
    public const NO_TRANSLATION_NEEDED = 'NO_TRANSLATION_NEEDED';
    public const TRANSLATED_TO_TARGET_DIALECT = 'TRANSLATED_TO_TARGET_DIALECT';
    public const TRANSLATION_NEEDS_HUMAN_REVIEW = 'TRANSLATION_NEEDS_HUMAN_REVIEW';
    public const UNKNOWN_TO_SDK = 'UNKNOWN_TO_SDK';

    /**
     * @psalm-assert-if-true self::* $value
     */
    public static function exists(string $value): bool
    {
        return isset([
            self::NO_TRANSLATION_NEEDED => true,
            self::TRANSLATED_TO_TARGET_DIALECT => true,
            self::TRANSLATION_NEEDS_HUMAN_REVIEW => true,
        ][$value]);
    }
}
