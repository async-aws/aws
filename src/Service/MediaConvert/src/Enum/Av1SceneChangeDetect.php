<?php

namespace AsyncAws\MediaConvert\Enum;

/**
 * Keep the default value, Enabled, to have MediaConvert insert I-frames at scene changes that it automatically detects,
 * which improves video quality. Choose Disabled if you need a strictly fixed keyframe cadence instead. With AV1,
 * MediaConvert doesn't support Transition detection. Transition detection is accepted for backward compatibility but
 * behaves exactly the same as Enabled, so we recommend that you use Enabled instead. It also keeps the QVBR requirement
 * it has for other codecs: if you choose Transition detection in an AV1 output, Rate control mode must be QVBR. Choose
 * Enabled to get the same result with any rate control mode.
 */
final class Av1SceneChangeDetect
{
    public const DISABLED = 'DISABLED';
    public const ENABLED = 'ENABLED';
    public const TRANSITION_DETECTION = 'TRANSITION_DETECTION';
    public const UNKNOWN_TO_SDK = 'UNKNOWN_TO_SDK';

    /**
     * @psalm-assert-if-true self::* $value
     */
    public static function exists(string $value): bool
    {
        return isset([
            self::DISABLED => true,
            self::ENABLED => true,
            self::TRANSITION_DETECTION => true,
        ][$value]);
    }
}
