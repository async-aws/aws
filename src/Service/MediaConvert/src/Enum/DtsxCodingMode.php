<?php

namespace AsyncAws\MediaConvert\Enum;

/**
 * DTS:X coding mode. Determines the number of input channels and the channel layout that the encoder emits. -
 * CODING_MODE_5_1: 5.1 surround - CODING_MODE_5_1_4: 5.1.4 immersive.
 */
final class DtsxCodingMode
{
    public const CODING_MODE_5_1 = 'CODING_MODE_5_1';
    public const CODING_MODE_5_1_4 = 'CODING_MODE_5_1_4';
    public const UNKNOWN_TO_SDK = 'UNKNOWN_TO_SDK';

    /**
     * @psalm-assert-if-true self::* $value
     */
    public static function exists(string $value): bool
    {
        return isset([
            self::CODING_MODE_5_1 => true,
            self::CODING_MODE_5_1_4 => true,
        ][$value]);
    }
}
