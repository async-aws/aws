<?php

namespace AsyncAws\CodeDeploy\Enum;

/**
 * Why a waiting deployment has not started yet. The valid value is `TARGET_BUSY`. New values might be added. Treat a
 * value you don't recognize as waiting for an unknown reason.
 */
final class DeploymentWaitReason
{
    public const TARGET_BUSY = 'TARGET_BUSY';
    public const UNKNOWN_TO_SDK = 'UNKNOWN_TO_SDK';

    /**
     * @psalm-assert-if-true self::* $value
     */
    public static function exists(string $value): bool
    {
        return isset([
            self::TARGET_BUSY => true,
        ][$value]);
    }
}
