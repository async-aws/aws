<?php

namespace AsyncAws\MediaConvert\Exception;

use AsyncAws\Core\Exception\Http\ClientException;

/**
 * The service can't process your request because of a problem in the request. Please check your request form and
 * syntax.
 */
final class BadRequestException extends ClientException
{
}
