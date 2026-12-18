<?php

namespace AsyncAws\CodeDeploy\ValueObject;

use AsyncAws\CodeDeploy\Enum\DeploymentWaitReason;
use AsyncAws\Core\Exception\InvalidArgument;

/**
 * Information about a deployment that is waiting to start.
 */
final class DeploymentWaitInfo
{
    /**
     * Why the deployment is waiting. The valid value is:
     *
     * - `TARGET_BUSY`: Another deployment is running in the deployment group, or the group is reserved for a rollback. The
     *   deployment starts when the group is free. Rollbacks start before deployments that you create.
     *
     * A waiting deployment fails with error code `TIMEOUT` if it waits longer than the maximum wait time, measured from
     * when it was created. The default is 48 hours. Your account can have a different limit, from 1 hour to 7 days.
     * Rollbacks can wait up to 7 days.
     *
     * @var DeploymentWaitReason::*
     */
    private $reason;

    /**
     * The ID of the deployment that this deployment is waiting behind. It can be a deployment that CodeDeploy created in
     * your account, such as a rollback or an update of outdated instances. Deployments that Amazon EC2 Auto Scaling starts
     * never block a waiting deployment, so they never appear here. Absent when no deployment is running in the deployment
     * group.
     *
     * @var string|null
     */
    private $waitingBehindDeploymentId;

    /**
     * @param array{
     *   reason: DeploymentWaitReason::*,
     *   waitingBehindDeploymentId?: string|null,
     * } $input
     */
    public function __construct(array $input)
    {
        $this->reason = $input['reason'] ?? $this->throwException(new InvalidArgument('Missing required field "reason".'));
        $this->waitingBehindDeploymentId = $input['waitingBehindDeploymentId'] ?? null;
    }

    /**
     * @param array{
     *   reason: DeploymentWaitReason::*,
     *   waitingBehindDeploymentId?: string|null,
     * }|DeploymentWaitInfo $input
     */
    public static function create($input): self
    {
        return $input instanceof self ? $input : new self($input);
    }

    /**
     * @return DeploymentWaitReason::*
     */
    public function getReason(): string
    {
        return $this->reason;
    }

    public function getWaitingBehindDeploymentId(): ?string
    {
        return $this->waitingBehindDeploymentId;
    }

    /**
     * @return never
     */
    private function throwException(\Throwable $exception)
    {
        throw $exception;
    }
}
