<?php

namespace AsyncAws\CodeDeploy\Exception;

use AsyncAws\Core\Exception\Http\ClientException;

/**
 * The number of allowed deployments was exceeded.
 *
 * On a deployment group that uses deployment queuing, only one deployment that you create can wait at a time. Rollbacks
 * and updates of outdated instances wait separately and start first. A new deployment is rejected with this exception
 * if another deployment is already waiting, unless its `priority` is `EXPEDITED`. The error message names the waiting
 * deployment.
 */
final class DeploymentLimitExceededException extends ClientException
{
}
