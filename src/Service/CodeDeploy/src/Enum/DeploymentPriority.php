<?php

namespace AsyncAws\CodeDeploy\Enum;

/**
 * The priority of a deployment. Valid values are `NORMAL` (the default) and `EXPEDITED`.
 */
final class DeploymentPriority
{
    public const EXPEDITED = 'EXPEDITED';
    public const NORMAL = 'NORMAL';
    public const UNKNOWN_TO_SDK = 'UNKNOWN_TO_SDK';

    /**
     * @psalm-assert-if-true self::* $value
     */
    public static function exists(string $value): bool
    {
        return isset([
            self::EXPEDITED => true,
            self::NORMAL => true,
        ][$value]);
    }
}
