<?php

namespace AsyncAws\MediaConvert\Enum;

/**
 * Only use this setting when you set Adaptive quantization to one of the strength values, Low, Medium, High, Higher or
 * Max. When you set Adaptive quantization to Auto, MediaConvert enables this feature for you and you can't specify it
 * manually. When you enable adaptive quantization, the default value for Av1SpatialAdaptiveQuantization is Enabled.
 * Keep this default value to adjust quantization within each frame based on spatial variation of content complexity.
 * When you enable this feature, the encoder uses fewer bits on areas that can sustain more distortion with no
 * noticeable visual degradation and uses more bits on areas where any small distortion will be noticeable. For example,
 * complex textured blocks are encoded with fewer bits and smooth textured blocks are encoded with more bits. Enabling
 * this feature will almost always improve your video quality. Note, though, that this feature doesn't take into account
 * where the viewer's attention is likely to be. If viewers are likely to be focusing their attention on a part of the
 * screen with a lot of complex texture, you might choose to disable this feature. Related setting: With AV1 this filter
 * is on or off; the Adaptive quantization value does not change its strength.
 */
final class Av1SpatialAdaptiveQuantization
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
