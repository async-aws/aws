<?php

namespace AsyncAws\MediaConvert\Exception;

use AsyncAws\Core\Exception\Http\ClientException;

/**
 * The service couldn't complete your request because there is a conflict with the current state of the resource.
 */
final class ConflictException extends ClientException
{
}
