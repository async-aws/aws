<?php

namespace AsyncAws\MediaConvert\Exception;

use AsyncAws\Core\Exception\Http\ServerException;

/**
 * The service encountered an unexpected condition and can't fulfill your request.
 */
final class InternalServerErrorException extends ServerException
{
}
