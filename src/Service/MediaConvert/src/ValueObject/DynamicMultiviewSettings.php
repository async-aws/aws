<?php

namespace AsyncAws\MediaConvert\ValueObject;

use AsyncAws\Core\Exception\InvalidArgument;
use AsyncAws\MediaConvert\Enum\DynamicMultiviewSettingsEnabled;

/**
 * Dynamic Multiview settings. Encodes this video output so that a downstream packager can combine it with other outputs
 * in a Dynamic Multiview presentation, or replace parts of it. Available for H.264 and H.265 outputs. Enabling Dynamic
 * Multiview reduces compression efficiency.
 */
final class DynamicMultiviewSettings
{
    /**
     * Width, in pixels, of the black border on this Dynamic Multiview output. Applies only when Enabled is ENABLED. Specify
     * an even number from 0 to 100, or 0 for no border. Without regions, the border is drawn inside the edges of the
     * picture. Use 0 for an output that will be shown inside another output, such as an ad in a squeeze-back box. With
     * regions, on H.264 only, the border is a black band drawn just outside each region, on the region edges that are not
     * at the edge of the picture; the regions and the rest of the picture keep their size. Use it on a full-frame ad, such
     * as an L-band, that a downstream packager places around a program, to carry the outer half of the program's border,
     * and set it per output to the border width of the program rendition of the same size. If you leave this blank, H.264
     * outputs without regions get an automatic border and other outputs get no border. Setting Border width or Position
     * overrides the automatic border. You can't use a Border width other than 0 with Position, or with regions on an H.265
     * output. Outputs with Scaling behavior set to SMART_CROP ignore Border width and Position. On an H.264 output without
     * regions, Border width 0 requires Entropy encoding set to CABAC, a Profile other than Baseline, and Softness set to 0.
     *
     * @var int|null
     */
    private $borderWidth;

    /**
     * Choose Enabled to encode this video output for Dynamic Multiview. With no regions, the whole frame is one view in the
     * presentation. With regions, only those rectangles can be replaced. Keep the default value, Disabled, to leave Dynamic
     * Multiview off; regions must then be empty and Border width blank. Dynamic Multiview outputs must be progressive and
     * use a Dynamic sub-GOP of Static. MediaConvert also overrides some encoder settings on these outputs: Explicit
     * weighted prediction for H.264, and Tree block size and MV temporal predictor for H.265.
     *
     * @var DynamicMultiviewSettingsEnabled::*|null
     */
    private $enabled;

    /**
     * Optional rectangles that a downstream packager can replace with other content, such as an ad. MediaConvert fills each
     * region with black and encodes it independently of the rest of the frame. Leave empty to use the whole frame as one
     * view. An H.264 output can have up to 8 regions. An H.265 output can have only 1 region. Each region must lie inside
     * the picture and must not cover all of it. Set x, y, width and height to multiples of 16 for H.264, or 32 for H.265.
     * With regions, the output resolution doesn't need to be a multiple of 16 or 32. For H.265, the region must be at least
     * 256 pixels wide and 64 pixels tall. On each side, it must either touch the edge of the picture or leave at least 256
     * pixels to the left or right edge and 64 pixels to the top or bottom edge. On H.264, a Border width draws a black band
     * that wide just outside each region, on the region edges that are not at the edge of the picture.
     *
     * @var Rectangle[]|null
     */
    private $regions;

    /**
     * @param array{
     *   BorderWidth?: int|null,
     *   Enabled?: DynamicMultiviewSettingsEnabled::*|null,
     *   Regions?: array<Rectangle|array>|null,
     * } $input
     */
    public function __construct(array $input)
    {
        $this->borderWidth = $input['BorderWidth'] ?? null;
        $this->enabled = $input['Enabled'] ?? null;
        $this->regions = isset($input['Regions']) ? array_map([Rectangle::class, 'create'], $input['Regions']) : null;
    }

    /**
     * @param array{
     *   BorderWidth?: int|null,
     *   Enabled?: DynamicMultiviewSettingsEnabled::*|null,
     *   Regions?: array<Rectangle|array>|null,
     * }|DynamicMultiviewSettings $input
     */
    public static function create($input): self
    {
        return $input instanceof self ? $input : new self($input);
    }

    public function getBorderWidth(): ?int
    {
        return $this->borderWidth;
    }

    /**
     * @return DynamicMultiviewSettingsEnabled::*|null
     */
    public function getEnabled(): ?string
    {
        return $this->enabled;
    }

    /**
     * @return Rectangle[]
     */
    public function getRegions(): array
    {
        return $this->regions ?? [];
    }

    /**
     * @internal
     */
    public function requestBody(): array
    {
        $payload = [];
        if (null !== $v = $this->borderWidth) {
            $payload['borderWidth'] = $v;
        }
        if (null !== $v = $this->enabled) {
            if (!DynamicMultiviewSettingsEnabled::exists($v)) {
                /** @psalm-suppress NoValue */
                throw new InvalidArgument(\sprintf('Invalid parameter "enabled" for "%s". The value "%s" is not a valid "DynamicMultiviewSettingsEnabled".', __CLASS__, $v));
            }
            $payload['enabled'] = $v;
        }
        if (null !== $v = $this->regions) {
            $index = -1;
            $payload['regions'] = [];
            foreach ($v as $listValue) {
                ++$index;
                $payload['regions'][$index] = $listValue->requestBody();
            }
        }

        return $payload;
    }
}
