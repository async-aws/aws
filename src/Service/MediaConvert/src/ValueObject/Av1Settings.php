<?php

namespace AsyncAws\MediaConvert\ValueObject;

use AsyncAws\Core\Exception\InvalidArgument;
use AsyncAws\MediaConvert\Enum\Av1AdaptiveQuantization;
use AsyncAws\MediaConvert\Enum\Av1BitDepth;
use AsyncAws\MediaConvert\Enum\Av1FastDecode;
use AsyncAws\MediaConvert\Enum\Av1FilmGrainSynthesis;
use AsyncAws\MediaConvert\Enum\Av1FramerateControl;
use AsyncAws\MediaConvert\Enum\Av1FramerateConversionAlgorithm;
use AsyncAws\MediaConvert\Enum\Av1GopSizeUnits;
use AsyncAws\MediaConvert\Enum\Av1RateControlMode;
use AsyncAws\MediaConvert\Enum\Av1SceneChangeDetect;
use AsyncAws\MediaConvert\Enum\Av1SpatialAdaptiveQuantization;
use AsyncAws\MediaConvert\Enum\Av1TemporalAdaptiveQuantization;
use AsyncAws\MediaConvert\Enum\FrameMetricType;

/**
 * Required when you set Codec, under VideoDescription>CodecSettings to the value AV1.
 */
final class Av1Settings
{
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
     *
     * @var Av1AdaptiveQuantization::*|null
     */
    private $adaptiveQuantization;

    /**
     * Specify the Bit depth. You can choose 8-bit or 10-bit.
     *
     * @var Av1BitDepth::*|null
     */
    private $bitDepth;

    /**
     * Specify the average bitrate in bits per second. Required when Rate control mode is CBR.
     *
     * @var int|null
     */
    private $bitrate;

    /**
     * Choose Enabled to limit the AV1 feature set that MediaConvert uses, which reduces the complexity of decoding your
     * output in software. Keep the default value, Disabled, unless your playback devices need the simpler bitstream.
     * Encoding with Fast decode is slightly slower and gives comparable video quality.
     *
     * @var Av1FastDecode::*|null
     */
    private $fastDecode;

    /**
     * Film grain synthesis replaces film grain present in your content with similar quality synthesized AV1 film grain. We
     * recommend that you choose Enabled to reduce the bandwidth of your QVBR quality level 5, 6, 7, or 8 outputs. For QVBR
     * quality level 9 or 10 outputs we recommend that you keep the default value, Disabled. When you include Film grain
     * synthesis, you cannot include the Noise reducer preprocessor.
     *
     * @var Av1FilmGrainSynthesis::*|null
     */
    private $filmGrainSynthesis;

    /**
     * Use the Framerate setting to specify the frame rate for this output. If you want to keep the same frame rate as the
     * input video, choose Follow source. If you want to do frame rate conversion, choose a frame rate from the dropdown
     * list or choose Custom. The framerates shown in the dropdown list are decimal approximations of fractions. If you
     * choose Custom, specify your frame rate as a fraction.
     *
     * @var Av1FramerateControl::*|null
     */
    private $framerateControl;

    /**
     * Choose the method that you want MediaConvert to use when increasing or decreasing your video's frame rate. For
     * numerically simple conversions, such as 60 fps to 30 fps: We recommend that you keep the default value, Drop
     * duplicate. For numerically complex conversions, to avoid stutter: Choose Interpolate. This results in a smooth
     * picture, but might introduce undesirable video artifacts. For complex frame rate conversions, especially if your
     * source video has already been converted from its original cadence: Choose FrameFormer to do motion-compensated
     * interpolation. FrameFormer uses the best conversion method frame by frame. Note that using FrameFormer increases the
     * transcoding time and incurs a significant add-on cost. When you choose FrameFormer, your input video resolution must
     * be at least 128x96. To create an output with the same number of frames as your input: Choose Maintain frame count.
     * When you do, MediaConvert will not drop, interpolate, add, or otherwise change the frame count from your input to
     * your output. Note that since the frame count is maintained, the duration of your output will become shorter at higher
     * frame rates and longer at lower frame rates.
     *
     * @var Av1FramerateConversionAlgorithm::*|null
     */
    private $framerateConversionAlgorithm;

    /**
     * When you use the API for transcode jobs that use frame rate conversion, specify the frame rate as a fraction. For
     * example, 24000 / 1001 = 23.976 fps. Use FramerateDenominator to specify the denominator of this fraction. In this
     * example, use 1001 for the value of FramerateDenominator. When you use the console for transcode jobs that use frame
     * rate conversion, provide the value as a decimal number for Framerate. In this example, specify 23.976.
     *
     * @var int|null
     */
    private $framerateDenominator;

    /**
     * When you use the API for transcode jobs that use frame rate conversion, specify the frame rate as a fraction. For
     * example, 24000 / 1001 = 23.976 fps. Use FramerateNumerator to specify the numerator of this fraction. In this
     * example, use 24000 for the value of FramerateNumerator. When you use the console for transcode jobs that use frame
     * rate conversion, provide the value as a decimal number for Framerate. In this example, specify 23.976.
     *
     * @var int|null
     */
    private $framerateNumerator;

    /**
     * Specify the GOP length (keyframe interval). Use GOP size units to say whether this value is in frames or in seconds.
     * This value must be greater than zero. With AV1, MediaConvert can't choose the GOP length for you, so you must specify
     * it.
     *
     * @var float|null
     */
    private $gopSize;

    /**
     * Specify the units for GOP size. If you don't specify a value, MediaConvert treats GOP size as a number of frames.
     * With AV1, MediaConvert can't choose the GOP length for you, so there is no automatic option here: specify the GOP
     * length in the related setting GOP size, in frames or in seconds.
     *
     * @var Av1GopSizeUnits::*|null
     */
    private $gopSizeUnits;

    /**
     * Maximum bitrate in bits/second. For example, enter five megabits per second as 5000000. Required when Rate control
     * mode is QVBR.
     *
     * @var int|null
     */
    private $maxBitrate;

    /**
     * Specify the number of B-frames between reference frames, in the range of 0-15. For AV1 encoding, we recommend the
     * default value, 15, which gives the lowest bitrate and smallest file size. Choose a smaller number for better video
     * quality at a higher bitrate.
     *
     * @var int|null
     */
    private $numberBFramesBetweenReferenceFrames;

    /**
     * Optionally choose one or more per frame metric reports to generate along with your output. You can use these metrics
     * to analyze your video output according to one or more commonly used image quality metrics. You can specify per frame
     * metrics for output groups or for individual outputs. When you do, MediaConvert writes a CSV (Comma-Separated Values)
     * file to your S3 output destination, named after the output name and metric type. For example: videofile_PSNR.csv Jobs
     * that generate per frame metrics will take longer to complete, depending on the resolution and complexity of your
     * output. For example, some 4K jobs might take up to twice as long to complete. Note that when analyzing the video
     * quality of your output, or when comparing the video quality of multiple different outputs, we generally also
     * recommend a detailed visual review in a controlled environment. You can choose from the following per frame metrics:
     * * PSNR: Peak Signal-to-Noise Ratio * SSIM: Structural Similarity Index Measure * MS_SSIM: Multi-Scale Similarity
     * Index Measure * PSNR_HVS: Peak Signal-to-Noise Ratio, Human Visual System * VMAF: Video Multi-Method Assessment
     * Fusion * QVBR: Quality-Defined Variable Bitrate. This option is only available when your output uses the QVBR rate
     * control mode. * SHOT_CHANGE: Shot Changes.
     *
     * @var list<FrameMetricType::*>|null
     */
    private $perFrameMetrics;

    /**
     * Settings for quality-defined variable bitrate encoding with the AV1 codec. Use these settings only when you set QVBR
     * for Rate control mode.
     *
     * @var Av1QvbrSettings|null
     */
    private $qvbrSettings;

    /**
     * 'With AV1 outputs, for rate control mode, MediaConvert supports quality-defined variable bitrate (QVBR) and constant
     * bitrate (CBR). You can''t use VBR.'.
     *
     * @var Av1RateControlMode::*|null
     */
    private $rateControlMode;

    /**
     * Keep the default value, Enabled, to have MediaConvert insert I-frames at scene changes that it automatically detects,
     * which improves video quality. Choose Disabled if you need a strictly fixed keyframe cadence instead. With AV1,
     * MediaConvert doesn't support Transition detection. Transition detection is accepted for backward compatibility but
     * behaves exactly the same as Enabled, so we recommend that you use Enabled instead. It also keeps the QVBR requirement
     * it has for other codecs: if you choose Transition detection in an AV1 output, Rate control mode must be QVBR. Choose
     * Enabled to get the same result with any rate control mode.
     *
     * @var Av1SceneChangeDetect::*|null
     */
    private $sceneChangeDetect;

    /**
     * Specify the number of slices per picture. This value must be 1, 2, 4, 8, 16, or 32. For progressive pictures, this
     * value must be less than or equal to the number of macroblock rows. For interlaced pictures, this value must be less
     * than or equal to half the number of macroblock rows.
     *
     * @var int|null
     */
    private $slices;

    /**
     * Optional. Specify the duration, in milliseconds, of the sliding window over which MediaConvert enforces your Peak
     * bitrate. When you specify a Peak bitrate but omit this value, MediaConvert uses a default sliding window of 1000.
     *
     * @var int|null
     */
    private $slidingWindowMs;

    /**
     * Optional. Specify an instantaneous peak bitrate ceiling, in bits/second, that MediaConvert enforces over the sliding
     * window set by Peak bitrate window. For example, enter fifty megabits per second as 50000000. Applies in the QVBR rate
     * control mode. When you specify a value below Max bitrate, MediaConvert raises it to Max bitrate.
     *
     * @var int|null
     */
    private $slidingWindowPeakBitrate;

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
     *
     * @var Av1SpatialAdaptiveQuantization::*|null
     */
    private $spatialAdaptiveQuantization;

    /**
     * Only use this setting when you set Adaptive quantization to one of the strength values, Low, Medium, High, Higher or
     * Max. When you set Adaptive quantization to Auto, MediaConvert enables this feature for you and you can't specify it
     * manually. When you enable adaptive quantization, the default value for Av1TemporalAdaptiveQuantization is Enabled.
     * Keep this default value to adjust quantization within each frame based on temporal variation of content complexity.
     * When you enable this feature, the encoder uses fewer bits on areas of the frame that aren't moving and uses more bits
     * on complex objects with sharp edges that move a lot. For example, this feature improves the readability of text
     * tickers on newscasts and scoreboards on sports matches. Enabling this feature will almost always improve your video
     * quality. Note, though, that this feature doesn't take into account where the viewer's attention is likely to be. If
     * viewers are likely to be focusing their attention on a part of the screen that doesn't have moving objects with sharp
     * edges, such as sports athletes' faces, you might choose to set Av1TemporalAdaptiveQuantization to Disabled. Related
     * setting: With AV1 this filter is on or off; the Adaptive quantization value does not change its strength.
     *
     * @var Av1TemporalAdaptiveQuantization::*|null
     */
    private $temporalAdaptiveQuantization;

    /**
     * @param array{
     *   AdaptiveQuantization?: Av1AdaptiveQuantization::*|null,
     *   BitDepth?: Av1BitDepth::*|null,
     *   Bitrate?: int|null,
     *   FastDecode?: Av1FastDecode::*|null,
     *   FilmGrainSynthesis?: Av1FilmGrainSynthesis::*|null,
     *   FramerateControl?: Av1FramerateControl::*|null,
     *   FramerateConversionAlgorithm?: Av1FramerateConversionAlgorithm::*|null,
     *   FramerateDenominator?: int|null,
     *   FramerateNumerator?: int|null,
     *   GopSize?: float|null,
     *   GopSizeUnits?: Av1GopSizeUnits::*|null,
     *   MaxBitrate?: int|null,
     *   NumberBFramesBetweenReferenceFrames?: int|null,
     *   PerFrameMetrics?: array<FrameMetricType::*>|null,
     *   QvbrSettings?: Av1QvbrSettings|array|null,
     *   RateControlMode?: Av1RateControlMode::*|null,
     *   SceneChangeDetect?: Av1SceneChangeDetect::*|null,
     *   Slices?: int|null,
     *   SlidingWindowMs?: int|null,
     *   SlidingWindowPeakBitrate?: int|null,
     *   SpatialAdaptiveQuantization?: Av1SpatialAdaptiveQuantization::*|null,
     *   TemporalAdaptiveQuantization?: Av1TemporalAdaptiveQuantization::*|null,
     * } $input
     */
    public function __construct(array $input)
    {
        $this->adaptiveQuantization = $input['AdaptiveQuantization'] ?? null;
        $this->bitDepth = $input['BitDepth'] ?? null;
        $this->bitrate = $input['Bitrate'] ?? null;
        $this->fastDecode = $input['FastDecode'] ?? null;
        $this->filmGrainSynthesis = $input['FilmGrainSynthesis'] ?? null;
        $this->framerateControl = $input['FramerateControl'] ?? null;
        $this->framerateConversionAlgorithm = $input['FramerateConversionAlgorithm'] ?? null;
        $this->framerateDenominator = $input['FramerateDenominator'] ?? null;
        $this->framerateNumerator = $input['FramerateNumerator'] ?? null;
        $this->gopSize = $input['GopSize'] ?? null;
        $this->gopSizeUnits = $input['GopSizeUnits'] ?? null;
        $this->maxBitrate = $input['MaxBitrate'] ?? null;
        $this->numberBFramesBetweenReferenceFrames = $input['NumberBFramesBetweenReferenceFrames'] ?? null;
        $this->perFrameMetrics = $input['PerFrameMetrics'] ?? null;
        $this->qvbrSettings = isset($input['QvbrSettings']) ? Av1QvbrSettings::create($input['QvbrSettings']) : null;
        $this->rateControlMode = $input['RateControlMode'] ?? null;
        $this->sceneChangeDetect = $input['SceneChangeDetect'] ?? null;
        $this->slices = $input['Slices'] ?? null;
        $this->slidingWindowMs = $input['SlidingWindowMs'] ?? null;
        $this->slidingWindowPeakBitrate = $input['SlidingWindowPeakBitrate'] ?? null;
        $this->spatialAdaptiveQuantization = $input['SpatialAdaptiveQuantization'] ?? null;
        $this->temporalAdaptiveQuantization = $input['TemporalAdaptiveQuantization'] ?? null;
    }

    /**
     * @param array{
     *   AdaptiveQuantization?: Av1AdaptiveQuantization::*|null,
     *   BitDepth?: Av1BitDepth::*|null,
     *   Bitrate?: int|null,
     *   FastDecode?: Av1FastDecode::*|null,
     *   FilmGrainSynthesis?: Av1FilmGrainSynthesis::*|null,
     *   FramerateControl?: Av1FramerateControl::*|null,
     *   FramerateConversionAlgorithm?: Av1FramerateConversionAlgorithm::*|null,
     *   FramerateDenominator?: int|null,
     *   FramerateNumerator?: int|null,
     *   GopSize?: float|null,
     *   GopSizeUnits?: Av1GopSizeUnits::*|null,
     *   MaxBitrate?: int|null,
     *   NumberBFramesBetweenReferenceFrames?: int|null,
     *   PerFrameMetrics?: array<FrameMetricType::*>|null,
     *   QvbrSettings?: Av1QvbrSettings|array|null,
     *   RateControlMode?: Av1RateControlMode::*|null,
     *   SceneChangeDetect?: Av1SceneChangeDetect::*|null,
     *   Slices?: int|null,
     *   SlidingWindowMs?: int|null,
     *   SlidingWindowPeakBitrate?: int|null,
     *   SpatialAdaptiveQuantization?: Av1SpatialAdaptiveQuantization::*|null,
     *   TemporalAdaptiveQuantization?: Av1TemporalAdaptiveQuantization::*|null,
     * }|Av1Settings $input
     */
    public static function create($input): self
    {
        return $input instanceof self ? $input : new self($input);
    }

    /**
     * @return Av1AdaptiveQuantization::*|null
     */
    public function getAdaptiveQuantization(): ?string
    {
        return $this->adaptiveQuantization;
    }

    /**
     * @return Av1BitDepth::*|null
     */
    public function getBitDepth(): ?string
    {
        return $this->bitDepth;
    }

    public function getBitrate(): ?int
    {
        return $this->bitrate;
    }

    /**
     * @return Av1FastDecode::*|null
     */
    public function getFastDecode(): ?string
    {
        return $this->fastDecode;
    }

    /**
     * @return Av1FilmGrainSynthesis::*|null
     */
    public function getFilmGrainSynthesis(): ?string
    {
        return $this->filmGrainSynthesis;
    }

    /**
     * @return Av1FramerateControl::*|null
     */
    public function getFramerateControl(): ?string
    {
        return $this->framerateControl;
    }

    /**
     * @return Av1FramerateConversionAlgorithm::*|null
     */
    public function getFramerateConversionAlgorithm(): ?string
    {
        return $this->framerateConversionAlgorithm;
    }

    public function getFramerateDenominator(): ?int
    {
        return $this->framerateDenominator;
    }

    public function getFramerateNumerator(): ?int
    {
        return $this->framerateNumerator;
    }

    public function getGopSize(): ?float
    {
        return $this->gopSize;
    }

    /**
     * @return Av1GopSizeUnits::*|null
     */
    public function getGopSizeUnits(): ?string
    {
        return $this->gopSizeUnits;
    }

    public function getMaxBitrate(): ?int
    {
        return $this->maxBitrate;
    }

    public function getNumberBFramesBetweenReferenceFrames(): ?int
    {
        return $this->numberBFramesBetweenReferenceFrames;
    }

    /**
     * @return list<FrameMetricType::*>
     */
    public function getPerFrameMetrics(): array
    {
        return $this->perFrameMetrics ?? [];
    }

    public function getQvbrSettings(): ?Av1QvbrSettings
    {
        return $this->qvbrSettings;
    }

    /**
     * @return Av1RateControlMode::*|null
     */
    public function getRateControlMode(): ?string
    {
        return $this->rateControlMode;
    }

    /**
     * @return Av1SceneChangeDetect::*|null
     */
    public function getSceneChangeDetect(): ?string
    {
        return $this->sceneChangeDetect;
    }

    public function getSlices(): ?int
    {
        return $this->slices;
    }

    public function getSlidingWindowMs(): ?int
    {
        return $this->slidingWindowMs;
    }

    public function getSlidingWindowPeakBitrate(): ?int
    {
        return $this->slidingWindowPeakBitrate;
    }

    /**
     * @return Av1SpatialAdaptiveQuantization::*|null
     */
    public function getSpatialAdaptiveQuantization(): ?string
    {
        return $this->spatialAdaptiveQuantization;
    }

    /**
     * @return Av1TemporalAdaptiveQuantization::*|null
     */
    public function getTemporalAdaptiveQuantization(): ?string
    {
        return $this->temporalAdaptiveQuantization;
    }

    /**
     * @internal
     */
    public function requestBody(): array
    {
        $payload = [];
        if (null !== $v = $this->adaptiveQuantization) {
            if (!Av1AdaptiveQuantization::exists($v)) {
                /** @psalm-suppress NoValue */
                throw new InvalidArgument(\sprintf('Invalid parameter "adaptiveQuantization" for "%s". The value "%s" is not a valid "Av1AdaptiveQuantization".', __CLASS__, $v));
            }
            $payload['adaptiveQuantization'] = $v;
        }
        if (null !== $v = $this->bitDepth) {
            if (!Av1BitDepth::exists($v)) {
                /** @psalm-suppress NoValue */
                throw new InvalidArgument(\sprintf('Invalid parameter "bitDepth" for "%s". The value "%s" is not a valid "Av1BitDepth".', __CLASS__, $v));
            }
            $payload['bitDepth'] = $v;
        }
        if (null !== $v = $this->bitrate) {
            $payload['bitrate'] = $v;
        }
        if (null !== $v = $this->fastDecode) {
            if (!Av1FastDecode::exists($v)) {
                /** @psalm-suppress NoValue */
                throw new InvalidArgument(\sprintf('Invalid parameter "fastDecode" for "%s". The value "%s" is not a valid "Av1FastDecode".', __CLASS__, $v));
            }
            $payload['fastDecode'] = $v;
        }
        if (null !== $v = $this->filmGrainSynthesis) {
            if (!Av1FilmGrainSynthesis::exists($v)) {
                /** @psalm-suppress NoValue */
                throw new InvalidArgument(\sprintf('Invalid parameter "filmGrainSynthesis" for "%s". The value "%s" is not a valid "Av1FilmGrainSynthesis".', __CLASS__, $v));
            }
            $payload['filmGrainSynthesis'] = $v;
        }
        if (null !== $v = $this->framerateControl) {
            if (!Av1FramerateControl::exists($v)) {
                /** @psalm-suppress NoValue */
                throw new InvalidArgument(\sprintf('Invalid parameter "framerateControl" for "%s". The value "%s" is not a valid "Av1FramerateControl".', __CLASS__, $v));
            }
            $payload['framerateControl'] = $v;
        }
        if (null !== $v = $this->framerateConversionAlgorithm) {
            if (!Av1FramerateConversionAlgorithm::exists($v)) {
                /** @psalm-suppress NoValue */
                throw new InvalidArgument(\sprintf('Invalid parameter "framerateConversionAlgorithm" for "%s". The value "%s" is not a valid "Av1FramerateConversionAlgorithm".', __CLASS__, $v));
            }
            $payload['framerateConversionAlgorithm'] = $v;
        }
        if (null !== $v = $this->framerateDenominator) {
            $payload['framerateDenominator'] = $v;
        }
        if (null !== $v = $this->framerateNumerator) {
            $payload['framerateNumerator'] = $v;
        }
        if (null !== $v = $this->gopSize) {
            $payload['gopSize'] = $v;
        }
        if (null !== $v = $this->gopSizeUnits) {
            if (!Av1GopSizeUnits::exists($v)) {
                /** @psalm-suppress NoValue */
                throw new InvalidArgument(\sprintf('Invalid parameter "gopSizeUnits" for "%s". The value "%s" is not a valid "Av1GopSizeUnits".', __CLASS__, $v));
            }
            $payload['gopSizeUnits'] = $v;
        }
        if (null !== $v = $this->maxBitrate) {
            $payload['maxBitrate'] = $v;
        }
        if (null !== $v = $this->numberBFramesBetweenReferenceFrames) {
            $payload['numberBFramesBetweenReferenceFrames'] = $v;
        }
        if (null !== $v = $this->perFrameMetrics) {
            $index = -1;
            $payload['perFrameMetrics'] = [];
            foreach ($v as $listValue) {
                ++$index;
                if (!FrameMetricType::exists($listValue)) {
                    /** @psalm-suppress NoValue */
                    throw new InvalidArgument(\sprintf('Invalid parameter "perFrameMetrics" for "%s". The value "%s" is not a valid "FrameMetricType".', __CLASS__, $listValue));
                }
                $payload['perFrameMetrics'][$index] = $listValue;
            }
        }
        if (null !== $v = $this->qvbrSettings) {
            $payload['qvbrSettings'] = $v->requestBody();
        }
        if (null !== $v = $this->rateControlMode) {
            if (!Av1RateControlMode::exists($v)) {
                /** @psalm-suppress NoValue */
                throw new InvalidArgument(\sprintf('Invalid parameter "rateControlMode" for "%s". The value "%s" is not a valid "Av1RateControlMode".', __CLASS__, $v));
            }
            $payload['rateControlMode'] = $v;
        }
        if (null !== $v = $this->sceneChangeDetect) {
            if (!Av1SceneChangeDetect::exists($v)) {
                /** @psalm-suppress NoValue */
                throw new InvalidArgument(\sprintf('Invalid parameter "sceneChangeDetect" for "%s". The value "%s" is not a valid "Av1SceneChangeDetect".', __CLASS__, $v));
            }
            $payload['sceneChangeDetect'] = $v;
        }
        if (null !== $v = $this->slices) {
            $payload['slices'] = $v;
        }
        if (null !== $v = $this->slidingWindowMs) {
            $payload['slidingWindowMs'] = $v;
        }
        if (null !== $v = $this->slidingWindowPeakBitrate) {
            $payload['slidingWindowPeakBitrate'] = $v;
        }
        if (null !== $v = $this->spatialAdaptiveQuantization) {
            if (!Av1SpatialAdaptiveQuantization::exists($v)) {
                /** @psalm-suppress NoValue */
                throw new InvalidArgument(\sprintf('Invalid parameter "spatialAdaptiveQuantization" for "%s". The value "%s" is not a valid "Av1SpatialAdaptiveQuantization".', __CLASS__, $v));
            }
            $payload['spatialAdaptiveQuantization'] = $v;
        }
        if (null !== $v = $this->temporalAdaptiveQuantization) {
            if (!Av1TemporalAdaptiveQuantization::exists($v)) {
                /** @psalm-suppress NoValue */
                throw new InvalidArgument(\sprintf('Invalid parameter "temporalAdaptiveQuantization" for "%s". The value "%s" is not a valid "Av1TemporalAdaptiveQuantization".', __CLASS__, $v));
            }
            $payload['temporalAdaptiveQuantization'] = $v;
        }

        return $payload;
    }
}
