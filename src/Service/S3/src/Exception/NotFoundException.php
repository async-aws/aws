<?php

namespace AsyncAws\S3\Exception;

use AsyncAws\Core\Exception\Http\ClientException;

/**
 * The specified content does not exist.
 */
final class NotFoundException extends ClientException
{
}
