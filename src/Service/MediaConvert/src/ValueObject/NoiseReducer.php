<?php

namespace AsyncAws\MediaConvert\ValueObject;

use AsyncAws\Core\Exception\InvalidArgument;
use AsyncAws\MediaConvert\Enum\NoiseReducerFilter;

/**
 * Enable the Noise reducer feature to remove noise from your video output if necessary. Enable or disable this feature
 * for each output individually. When you enable Noise reducer, you must also select a value for Noise reducer filter.
 * Note that MediaConvert applies the Perceptual filter at Strength 1 by default to AVC, HEVC, AV1, MPEG-2, VP8, and VP9
 * outputs, whether or not you enable Noise reducer. To turn that off, enable Noise reducer and set Noise reducer filter
 * to None. For AVC outputs, when you include Noise reducer, you cannot include the Bandwidth reduction filter.
 */
final class NoiseReducer
{
    /**
     * Use Noise reducer filter to select one of the following spatial image filtering functions. To use this setting, you
     * must also enable Noise reducer. * Bilateral preserves edges while reducing noise. * Mean (softest), Gaussian,
     * Lanczos, and Sharpen (sharpest) do convolution filtering. * Conserve does min/max noise reduction. * Spatial does
     * frequency-domain filtering based on JND principles. * Temporal optimizes video quality for complex motion. *
     * Perceptual exploits perceptual masking, avoiding encoding bits spent on imperceptible detail. * None disables noise
     * reduction, including the perceptual filter that MediaConvert otherwise applies by default for AVC, HEVC, AV1, MPEG-2,
     * VP8, and VP9 outputs. MediaConvert doesn't apply that default to mezzanine and archival outputs (AVC-Intra, XAVC,
     * Apple ProRes, VC3, Uncompressed), to frame capture outputs, or to outputs that use Dolby Vision, which doesn't
     * support any noise reducer.
     *
     * @var NoiseReducerFilter::*|null
     */
    private $filter;

    /**
     * Settings for a noise reducer filter.
     *
     * @var NoiseReducerFilterSettings|null
     */
    private $filterSettings;

    /**
     * Noise reducer filter settings for spatial filter.
     *
     * @var NoiseReducerSpatialFilterSettings|null
     */
    private $spatialFilterSettings;

    /**
     * Noise reducer filter settings for temporal filter.
     *
     * @var NoiseReducerTemporalFilterSettings|null
     */
    private $temporalFilterSettings;

    /**
     * @param array{
     *   Filter?: NoiseReducerFilter::*|null,
     *   FilterSettings?: NoiseReducerFilterSettings|array|null,
     *   SpatialFilterSettings?: NoiseReducerSpatialFilterSettings|array|null,
     *   TemporalFilterSettings?: NoiseReducerTemporalFilterSettings|array|null,
     * } $input
     */
    public function __construct(array $input)
    {
        $this->filter = $input['Filter'] ?? null;
        $this->filterSettings = isset($input['FilterSettings']) ? NoiseReducerFilterSettings::create($input['FilterSettings']) : null;
        $this->spatialFilterSettings = isset($input['SpatialFilterSettings']) ? NoiseReducerSpatialFilterSettings::create($input['SpatialFilterSettings']) : null;
        $this->temporalFilterSettings = isset($input['TemporalFilterSettings']) ? NoiseReducerTemporalFilterSettings::create($input['TemporalFilterSettings']) : null;
    }

    /**
     * @param array{
     *   Filter?: NoiseReducerFilter::*|null,
     *   FilterSettings?: NoiseReducerFilterSettings|array|null,
     *   SpatialFilterSettings?: NoiseReducerSpatialFilterSettings|array|null,
     *   TemporalFilterSettings?: NoiseReducerTemporalFilterSettings|array|null,
     * }|NoiseReducer $input
     */
    public static function create($input): self
    {
        return $input instanceof self ? $input : new self($input);
    }

    /**
     * @return NoiseReducerFilter::*|null
     */
    public function getFilter(): ?string
    {
        return $this->filter;
    }

    public function getFilterSettings(): ?NoiseReducerFilterSettings
    {
        return $this->filterSettings;
    }

    public function getSpatialFilterSettings(): ?NoiseReducerSpatialFilterSettings
    {
        return $this->spatialFilterSettings;
    }

    public function getTemporalFilterSettings(): ?NoiseReducerTemporalFilterSettings
    {
        return $this->temporalFilterSettings;
    }

    /**
     * @internal
     */
    public function requestBody(): array
    {
        $payload = [];
        if (null !== $v = $this->filter) {
            if (!NoiseReducerFilter::exists($v)) {
                /** @psalm-suppress NoValue */
                throw new InvalidArgument(\sprintf('Invalid parameter "filter" for "%s". The value "%s" is not a valid "NoiseReducerFilter".', __CLASS__, $v));
            }
            $payload['filter'] = $v;
        }
        if (null !== $v = $this->filterSettings) {
            $payload['filterSettings'] = $v->requestBody();
        }
        if (null !== $v = $this->spatialFilterSettings) {
            $payload['spatialFilterSettings'] = $v->requestBody();
        }
        if (null !== $v = $this->temporalFilterSettings) {
            $payload['temporalFilterSettings'] = $v->requestBody();
        }

        return $payload;
    }
}
