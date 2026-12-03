<?php

namespace AsyncAws\Route53\ValueObject;

use AsyncAws\Core\Exception\InvalidArgument;
use AsyncAws\Route53\Enum\AZAffinityLocationType;

/**
 * Specifies the location that an AZ-affinity resource record set answers DNS queries from. For the location types, from
 * most to least specific, see `LocationType`. A query matches a location when Route 53 VPC Resolver reports that the
 * query came from an Availability Zone (AZ) in that location. If Route 53 doesn't know which AZ a query came from, the
 * query matches only the record for the `Global` location type. AZ-affinity routing chooses which record to return. It
 * doesn't restrict which clients can get a record. You must specify both `LocationType` and `LocationId`.
 *
 * To have Route 53 fall back to a less specific location when a resource is unhealthy, associate a health check with
 * each record, or set `EvaluateTargetHealth` to `true` for alias records. If every record that matches a query is
 * unhealthy, Route 53 responds with the most specific one.
 */
final class AZAffinity
{
    /**
     * The level of the location that `LocationId` identifies. Valid values, from most to least specific:
     *
     * - `AvailabilityZone`: A single Availability Zone.
     * - `AvailabilityZoneGroup`: A Zone Group, which is a group of Availability Zones in an Amazon Web Services Region.
     * - `Region`: An entire Amazon Web Services Region.
     * - `Partition`: An entire Amazon Web Services partition.
     * - `Global`: All locations.
     *
     * We recommend that you create a record for the `Global` location type so that every query gets an answer. Route 53
     * responds with it when a query matches no more specific record, or when it's the only healthy record that matches.
     * Without a `Global` record, Route 53 returns a "no answer" response to queries that don't match any other record.
     *
     * @var AZAffinityLocationType::*|null
     */
    private $locationType;

    /**
     * The ID of the location. You can specify only generally available Availability Zones and Zone Groups. Zone Group,
     * Region, and partition IDs must belong to a partition that you can use. Specify the ID in lowercase, in the format
     * that corresponds to `LocationType`:
     *
     * - For `AvailabilityZone`, the Availability Zone ID (not the Availability Zone name or a Local Zone ID), such as
     *   `use1-az1`.
     * - For `AvailabilityZoneGroup`, the Zone Group that an Availability Zone belongs to (not a Local Zone group), such as
     *   `us-east-1-zg-1`.
     * - For `Region`, the Region code, such as `us-east-1`.
     * - For `Partition`, the partition name, such as `aws`.
     * - For `Global`, the value `global`.
     *
     * @var string|null
     */
    private $locationId;

    /**
     * @param array{
     *   LocationType?: AZAffinityLocationType::*|null,
     *   LocationId?: string|null,
     * } $input
     */
    public function __construct(array $input)
    {
        $this->locationType = $input['LocationType'] ?? null;
        $this->locationId = $input['LocationId'] ?? null;
    }

    /**
     * @param array{
     *   LocationType?: AZAffinityLocationType::*|null,
     *   LocationId?: string|null,
     * }|AZAffinity $input
     */
    public static function create($input): self
    {
        return $input instanceof self ? $input : new self($input);
    }

    public function getLocationId(): ?string
    {
        return $this->locationId;
    }

    /**
     * @return AZAffinityLocationType::*|null
     */
    public function getLocationType(): ?string
    {
        return $this->locationType;
    }

    /**
     * @internal
     */
    public function requestBody(\DOMElement $node, \DOMDocument $document): void
    {
        if (null !== $v = $this->locationType) {
            if (!AZAffinityLocationType::exists($v)) {
                /** @psalm-suppress NoValue */
                throw new InvalidArgument(\sprintf('Invalid parameter "LocationType" for "%s". The value "%s" is not a valid "AZAffinityLocationType".', __CLASS__, $v));
            }
            $node->appendChild($document->createElement('LocationType', $v));
        }
        if (null !== $v = $this->locationId) {
            $node->appendChild($document->createElement('LocationId', $v));
        }
    }
}
