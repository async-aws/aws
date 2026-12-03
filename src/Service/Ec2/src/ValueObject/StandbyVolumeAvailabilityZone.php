<?php

namespace AsyncAws\Ec2\ValueObject;

/**
 * A standby Availability Zone of a Multi-Availability Zone volume.
 */
final class StandbyVolumeAvailabilityZone
{
    /**
     * The name of the standby Availability Zone.
     *
     * @var string|null
     */
    private $availabilityZone;

    /**
     * The ID of the standby Availability Zone.
     *
     * @var string|null
     */
    private $availabilityZoneId;

    /**
     * @param array{
     *   AvailabilityZone?: string|null,
     *   AvailabilityZoneId?: string|null,
     * } $input
     */
    public function __construct(array $input)
    {
        $this->availabilityZone = $input['AvailabilityZone'] ?? null;
        $this->availabilityZoneId = $input['AvailabilityZoneId'] ?? null;
    }

    /**
     * @param array{
     *   AvailabilityZone?: string|null,
     *   AvailabilityZoneId?: string|null,
     * }|StandbyVolumeAvailabilityZone $input
     */
    public static function create($input): self
    {
        return $input instanceof self ? $input : new self($input);
    }

    public function getAvailabilityZone(): ?string
    {
        return $this->availabilityZone;
    }

    public function getAvailabilityZoneId(): ?string
    {
        return $this->availabilityZoneId;
    }
}
