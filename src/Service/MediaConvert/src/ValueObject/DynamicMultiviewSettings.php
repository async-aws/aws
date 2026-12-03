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
     * Choose Enabled to encode this video output for Dynamic Multiview. With no regions, the whole frame is one view in the
     * presentation. With regions, only those rectangles can be replaced. Keep the default value, Disabled, to leave Dynamic
     * Multiview off; regions must then be empty. Dynamic Multiview outputs must be progressive and use a Dynamic sub-GOP of
     * Static. MediaConvert also overrides some encoder settings on these outputs: Explicit weighted prediction for H.264,
     * and Tree block size and MV temporal predictor for H.265.
     *
     * @var DynamicMultiviewSettingsEnabled::*|null
     */
    private $enabled;

    /**
     * Optional rectangles that a downstream packager can replace with other content, such as an ad. MediaConvert fills each
     * region with black and encodes it independently of the rest of the frame. Leave empty to use the whole frame as one
     * view. H.264 outputs support up to 8 regions; H.265 outputs support 1.
     *
     * @var Rectangle[]|null
     */
    private $regions;

    /**
     * @param array{
     *   Enabled?: DynamicMultiviewSettingsEnabled::*|null,
     *   Regions?: array<Rectangle|array>|null,
     * } $input
     */
    public function __construct(array $input)
    {
        $this->enabled = $input['Enabled'] ?? null;
        $this->regions = isset($input['Regions']) ? array_map([Rectangle::class, 'create'], $input['Regions']) : null;
    }

    /**
     * @param array{
     *   Enabled?: DynamicMultiviewSettingsEnabled::*|null,
     *   Regions?: array<Rectangle|array>|null,
     * }|DynamicMultiviewSettings $input
     */
    public static function create($input): self
    {
        return $input instanceof self ? $input : new self($input);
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
