<?php

namespace AsyncAws\MediaConvert\Exception;

use AsyncAws\Core\Exception\Http\ClientException;

/**
 * The resource you requested doesn't exist.
 */
final class NotFoundException extends ClientException
{
}
