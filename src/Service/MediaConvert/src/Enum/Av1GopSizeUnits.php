<?php

namespace AsyncAws\MediaConvert\Enum;

/**
 * Specify the units for GOP size. If you don't specify a value, MediaConvert treats GOP size as a number of frames.
 * With AV1, MediaConvert can't choose the GOP length for you, so there is no automatic option here: specify the GOP
 * length in the related setting GOP size, in frames or in seconds.
 */
final class Av1GopSizeUnits
{
    public const FRAMES = 'FRAMES';
    public const SECONDS = 'SECONDS';
    public const UNKNOWN_TO_SDK = 'UNKNOWN_TO_SDK';

    /**
     * @psalm-assert-if-true self::* $value
     */
    public static function exists(string $value): bool
    {
        return isset([
            self::FRAMES => true,
            self::SECONDS => true,
        ][$value]);
    }
}
