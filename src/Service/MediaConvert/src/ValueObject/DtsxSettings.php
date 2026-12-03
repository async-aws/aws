<?php

namespace AsyncAws\MediaConvert\ValueObject;

use AsyncAws\Core\Exception\InvalidArgument;
use AsyncAws\MediaConvert\Enum\DtsxCodingMode;

/**
 * Required when you set Codec to the value DTSX.
 */
final class DtsxSettings
{
    /**
     * Specify the average bitrate for the DTS:X Profile 2 stream, in bits per second. Valid values depend on the coding
     * mode: 160000, 192000, 224000, 256000, 288000 and 320000 for CODING_MODE_5_1, and 288000, 384000 and 448000 for
     * CODING_MODE_5_1_4.
     *
     * @var int|null
     */
    private $bitrate;

    /**
     * DTS:X coding mode. Determines the number of input channels and the channel layout that the encoder emits. -
     * CODING_MODE_5_1: 5.1 surround - CODING_MODE_5_1_4: 5.1.4 immersive.
     *
     * @var DtsxCodingMode::*|null
     */
    private $codingMode;

    /**
     * This value must be 48000. It represents the sample rate in Hz.
     *
     * @var int|null
     */
    private $sampleRate;

    /**
     * @param array{
     *   Bitrate?: int|null,
     *   CodingMode?: DtsxCodingMode::*|null,
     *   SampleRate?: int|null,
     * } $input
     */
    public function __construct(array $input)
    {
        $this->bitrate = $input['Bitrate'] ?? null;
        $this->codingMode = $input['CodingMode'] ?? null;
        $this->sampleRate = $input['SampleRate'] ?? null;
    }

    /**
     * @param array{
     *   Bitrate?: int|null,
     *   CodingMode?: DtsxCodingMode::*|null,
     *   SampleRate?: int|null,
     * }|DtsxSettings $input
     */
    public static function create($input): self
    {
        return $input instanceof self ? $input : new self($input);
    }

    public function getBitrate(): ?int
    {
        return $this->bitrate;
    }

    /**
     * @return DtsxCodingMode::*|null
     */
    public function getCodingMode(): ?string
    {
        return $this->codingMode;
    }

    public function getSampleRate(): ?int
    {
        return $this->sampleRate;
    }

    /**
     * @internal
     */
    public function requestBody(): array
    {
        $payload = [];
        if (null !== $v = $this->bitrate) {
            $payload['bitrate'] = $v;
        }
        if (null !== $v = $this->codingMode) {
            if (!DtsxCodingMode::exists($v)) {
                /** @psalm-suppress NoValue */
                throw new InvalidArgument(\sprintf('Invalid parameter "codingMode" for "%s". The value "%s" is not a valid "DtsxCodingMode".', __CLASS__, $v));
            }
            $payload['codingMode'] = $v;
        }
        if (null !== $v = $this->sampleRate) {
            $payload['sampleRate'] = $v;
        }

        return $payload;
    }
}
