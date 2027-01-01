<?php

namespace AsyncAws\MediaConvert\Exception;

use AsyncAws\Core\Exception\Http\ClientException;

/**
 * Too many requests have been sent in too short of a time. The service limits the rate at which it will accept
 * requests.
 */
final class TooManyRequestsException extends ClientException
{
}
