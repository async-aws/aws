<?php

namespace AsyncAws\MediaConvert\ValueObject;

use AsyncAws\Core\Exception\InvalidArgument;
use AsyncAws\MediaConvert\Enum\MxfAs10ShimName;

/**
 * Specify the AMWA AS-10 profile settings for MXF outputs when you set your MXF profile to AS-10.
 */
final class MxfAs10ProfileSettings
{
    /**
     * Specify the AMWA AS-10 shim (constraint set) for this output. HIGH_HD_2014 is the only supported shim.
     *
     * @var MxfAs10ShimName::*|null
     */
    private $shimName;

    /**
     * @param array{
     *   ShimName?: MxfAs10ShimName::*|null,
     * } $input
     */
    public function __construct(array $input)
    {
        $this->shimName = $input['ShimName'] ?? null;
    }

    /**
     * @param array{
     *   ShimName?: MxfAs10ShimName::*|null,
     * }|MxfAs10ProfileSettings $input
     */
    public static function create($input): self
    {
        return $input instanceof self ? $input : new self($input);
    }

    /**
     * @return MxfAs10ShimName::*|null
     */
    public function getShimName(): ?string
    {
        return $this->shimName;
    }

    /**
     * @internal
     */
    public function requestBody(): array
    {
        $payload = [];
        if (null !== $v = $this->shimName) {
            if (!MxfAs10ShimName::exists($v)) {
                /** @psalm-suppress NoValue */
                throw new InvalidArgument(\sprintf('Invalid parameter "shimName" for "%s". The value "%s" is not a valid "MxfAs10ShimName".', __CLASS__, $v));
            }
            $payload['shimName'] = $v;
        }

        return $payload;
    }
}
