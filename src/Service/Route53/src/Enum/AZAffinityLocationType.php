<?php

namespace AsyncAws\Route53\Enum;

final class AZAffinityLocationType
{
    public const AVAILABILITY_ZONE = 'AvailabilityZone';
    public const AVAILABILITY_ZONE_GROUP = 'AvailabilityZoneGroup';
    public const GLOBAL = 'Global';
    public const PARTITION = 'Partition';
    public const REGION = 'Region';
    public const UNKNOWN_TO_SDK = 'UNKNOWN_TO_SDK';

    /**
     * @psalm-assert-if-true self::* $value
     */
    public static function exists(string $value): bool
    {
        return isset([
            self::AVAILABILITY_ZONE => true,
            self::AVAILABILITY_ZONE_GROUP => true,
            self::GLOBAL => true,
            self::PARTITION => true,
            self::REGION => true,
        ][$value]);
    }
}
