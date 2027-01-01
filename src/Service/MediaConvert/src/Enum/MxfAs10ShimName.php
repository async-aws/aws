<?php

namespace AsyncAws\MediaConvert\Enum;

/**
 * Specify the AMWA AS-10 shim (constraint set) for this output. HIGH_HD_2014 is the only supported shim.
 */
final class MxfAs10ShimName
{
    public const HIGH_HD_2014 = 'HIGH_HD_2014';
    public const UNKNOWN_TO_SDK = 'UNKNOWN_TO_SDK';

    /**
     * @psalm-assert-if-true self::* $value
     */
    public static function exists(string $value): bool
    {
        return isset([
            self::HIGH_HD_2014 => true,
        ][$value]);
    }
}
