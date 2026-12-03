<?php

namespace AsyncAws\MediaConvert\ValueObject;

/**
 * Required when you set Codec to the value DTSC.
 */
final class DtscSettings
{
    /**
     * Specify the bitrate for the DTS Digital Surround stream, in bits per second. The only valid value is 768000.
     *
     * @var int|null
     */
    private $bitrate;

    /**
     * This value must be 48000. It represents the sample rate in Hz.
     *
     * @var int|null
     */
    private $sampleRate;

    /**
     * @param array{
     *   Bitrate?: int|null,
     *   SampleRate?: int|null,
     * } $input
     */
    public function __construct(array $input)
    {
        $this->bitrate = $input['Bitrate'] ?? null;
        $this->sampleRate = $input['SampleRate'] ?? null;
    }

    /**
     * @param array{
     *   Bitrate?: int|null,
     *   SampleRate?: int|null,
     * }|DtscSettings $input
     */
    public static function create($input): self
    {
        return $input instanceof self ? $input : new self($input);
    }

    public function getBitrate(): ?int
    {
        return $this->bitrate;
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
        if (null !== $v = $this->sampleRate) {
            $payload['sampleRate'] = $v;
        }

        return $payload;
    }
}
