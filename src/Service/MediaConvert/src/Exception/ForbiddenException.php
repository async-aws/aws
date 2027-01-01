<?php

namespace AsyncAws\MediaConvert\Exception;

use AsyncAws\Core\Exception\Http\ClientException;

/**
 * You don't have permissions for this action with the credentials you sent.
 */
final class ForbiddenException extends ClientException
{
}
