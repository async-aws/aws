<?php

namespace AsyncAws\MediaConvert\Enum;

/**
 * Choose Enabled to limit the AV1 feature set that MediaConvert uses, which reduces the complexity of decoding your
 * output in software. Keep the default value, Disabled, unless your playback devices need the simpler bitstream.
 * Encoding with Fast decode is slightly slower and gives comparable video quality.
 */
final class Av1FastDecode
{
    public const DISABLED = 'DISABLED';
    public const ENABLED = 'ENABLED';
    public const UNKNOWN_TO_SDK = 'UNKNOWN_TO_SDK';

    /**
     * @psalm-assert-if-true self::* $value
     */
    public static function exists(string $value): bool
    {
        return isset([
            self::DISABLED => true,
            self::ENABLED => true,
        ][$value]);
    }
}
