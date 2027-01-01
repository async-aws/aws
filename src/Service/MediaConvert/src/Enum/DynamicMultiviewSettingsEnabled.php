<?php

namespace AsyncAws\MediaConvert\Enum;

/**
 * Choose Enabled to encode this video output for Dynamic Multiview. With no regions, the whole frame is one view in the
 * presentation. With regions, only those rectangles can be replaced. Keep the default value, Disabled, to leave Dynamic
 * Multiview off; regions must then be empty and Border width blank. Dynamic Multiview outputs must be progressive and
 * use a Dynamic sub-GOP of Static. MediaConvert also overrides some encoder settings on these outputs: Explicit
 * weighted prediction for H.264, and Tree block size and MV temporal predictor for H.265.
 */
final class DynamicMultiviewSettingsEnabled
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
