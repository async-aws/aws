<?php

namespace AsyncAws\Route53\ValueObject;

use AsyncAws\Core\Exception\InvalidArgument;
use AsyncAws\Route53\Enum\HostedZoneTier;

/**
 * A complex type that contains an optional comment about your hosted zone. If you don't want to specify a comment, omit
 * both the `HostedZoneConfig` and `Comment` elements.
 */
final class HostedZoneConfig
{
    /**
     * Any comments that you want to include about the hosted zone.
     *
     * @var string|null
     */
    private $comment;

    /**
     * A value that indicates whether this is a private hosted zone.
     *
     * @var bool|null
     */
    private $privateZone;

    /**
     * The tier of the hosted zone. The tier controls which features you get and which optional features you can turn on.
     * Valid values are the following:
     *
     * - `STANDARD`:
     *
     *   `STANDARD` is the default tier for new hosted zones.
     * - `ADVANCED`:
     *
     *   `ADVANCED` is a tier that includes Change History and offers more optional features.
     *
     * If you don't specify a tier when you create a hosted zone, Route 53 uses `STANDARD`. Route 53 always returns this
     * value. For pricing information, see Amazon Route 53 pricing on the AWS website [^1].
     *
     * [^1]: https://aws.amazon.com/route53/pricing/
     *
     * @var HostedZoneTier::*|null
     */
    private $hostedZoneTier;

    /**
     * @param array{
     *   Comment?: string|null,
     *   PrivateZone?: bool|null,
     *   HostedZoneTier?: HostedZoneTier::*|null,
     * } $input
     */
    public function __construct(array $input)
    {
        $this->comment = $input['Comment'] ?? null;
        $this->privateZone = $input['PrivateZone'] ?? null;
        $this->hostedZoneTier = $input['HostedZoneTier'] ?? null;
    }

    /**
     * @param array{
     *   Comment?: string|null,
     *   PrivateZone?: bool|null,
     *   HostedZoneTier?: HostedZoneTier::*|null,
     * }|HostedZoneConfig $input
     */
    public static function create($input): self
    {
        return $input instanceof self ? $input : new self($input);
    }

    public function getComment(): ?string
    {
        return $this->comment;
    }

    /**
     * @return HostedZoneTier::*|null
     */
    public function getHostedZoneTier(): ?string
    {
        return $this->hostedZoneTier;
    }

    public function getPrivateZone(): ?bool
    {
        return $this->privateZone;
    }

    /**
     * @internal
     */
    public function requestBody(\DOMElement $node, \DOMDocument $document): void
    {
        if (null !== $v = $this->comment) {
            $node->appendChild($document->createElement('Comment', $v));
        }
        if (null !== $v = $this->privateZone) {
            $node->appendChild($document->createElement('PrivateZone', $v ? 'true' : 'false'));
        }
        if (null !== $v = $this->hostedZoneTier) {
            if (!HostedZoneTier::exists($v)) {
                /** @psalm-suppress NoValue */
                throw new InvalidArgument(\sprintf('Invalid parameter "HostedZoneTier" for "%s". The value "%s" is not a valid "HostedZoneTier".', __CLASS__, $v));
            }
            $node->appendChild($document->createElement('HostedZoneTier', $v));
        }
    }
}
