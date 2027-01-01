<?php

namespace AsyncAws\MediaConvert\Exception;

use AsyncAws\Core\Exception\Http\ClientException;

/**
 * You attempted to create more resources than the service allows based on service quotas.
 */
final class ServiceQuotaExceededException extends ClientException
{
}
