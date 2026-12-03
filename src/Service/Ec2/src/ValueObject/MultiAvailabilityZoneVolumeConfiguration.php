<?php

namespace AsyncAws\Ec2\ValueObject;

use AsyncAws\Ec2\Enum\MultiAzConfigurationType;

/**
 * The Multi-Availability Zone configuration of a volume.
 */
final class MultiAvailabilityZoneVolumeConfiguration
{
    /**
     * The type of Multi-Availability Zone configuration for the volume.
     *
     * Valid values: `multi-az-1`. For this configuration, the volume is synchronously replicated to a standby replica in a
     * second Availability Zone.
     *
     * @var MultiAzConfigurationType::*|null
     */
    private $configurationType;

    /**
     * The standby Availability Zone of the Multi-Availability Zone volume.
     *
     * @var StandbyVolumeAvailabilityZone[]|null
     */
    private $standbyAvailabilityZones;

    /**
     * @param array{
     *   ConfigurationType?: MultiAzConfigurationType::*|null,
     *   StandbyAvailabilityZones?: array<StandbyVolumeAvailabilityZone|array>|null,
     * } $input
     */
    public function __construct(array $input)
    {
        $this->configurationType = $input['ConfigurationType'] ?? null;
        $this->standbyAvailabilityZones = isset($input['StandbyAvailabilityZones']) ? array_map([StandbyVolumeAvailabilityZone::class, 'create'], $input['StandbyAvailabilityZones']) : null;
    }

    /**
     * @param array{
     *   ConfigurationType?: MultiAzConfigurationType::*|null,
     *   StandbyAvailabilityZones?: array<StandbyVolumeAvailabilityZone|array>|null,
     * }|MultiAvailabilityZoneVolumeConfiguration $input
     */
    public static function create($input): self
    {
        return $input instanceof self ? $input : new self($input);
    }

    /**
     * @return MultiAzConfigurationType::*|null
     */
    public function getConfigurationType(): ?string
    {
        return $this->configurationType;
    }

    /**
     * @return StandbyVolumeAvailabilityZone[]
     */
    public function getStandbyAvailabilityZones(): array
    {
        return $this->standbyAvailabilityZones ?? [];
    }
}
