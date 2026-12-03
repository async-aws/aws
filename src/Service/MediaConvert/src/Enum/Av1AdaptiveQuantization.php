<?php

namespace AsyncAws\MediaConvert\Enum;

/**
 * Specify whether MediaConvert applies adaptive quantization in this output. With AV1, adaptive quantization is on or
 * off; there is no strength to choose. Choose Auto to let MediaConvert manage adaptive quantization for you.
 * MediaConvert enables both Spatial adaptive quantization and Temporal adaptive quantization, and you can't specify
 * either one yourself. To choose the filters yourself, set Adaptive quantization to any of the strength values, Low,
 * Medium, High, Higher or Max, and then use the related settings Spatial adaptive quantization and Temporal adaptive
 * quantization. With AV1 these strength values all behave the same, because AV1 adaptive quantization has no strength.
 * If you don't want MediaConvert to do any adaptive quantization in this transcode, set Adaptive quantization to Off.
 * Related settings: The value that you choose here applies to the following settings: Av1SpatialAdaptiveQuantization
 * and Av1TemporalAdaptiveQuantization.
 */
final class Av1AdaptiveQuantization
{
    public const AUTO = 'AUTO';
    public const HIGH = 'HIGH';
    public const HIGHER = 'HIGHER';
    public const LOW = 'LOW';
    public const MAX = 'MAX';
    public const MEDIUM = 'MEDIUM';
    public const OFF = 'OFF';
    public const UNKNOWN_TO_SDK = 'UNKNOWN_TO_SDK';

    /**
     * @psalm-assert-if-true self::* $value
     */
    public static function exists(string $value): bool
    {
        return isset([
            self::AUTO => true,
            self::HIGH => true,
            self::HIGHER => true,
            self::LOW => true,
            self::MAX => true,
            self::MEDIUM => true,
            self::OFF => true,
        ][$value]);
    }
}
