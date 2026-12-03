<?php

namespace AsyncAws\S3\Exception;

use AsyncAws\Core\Exception\Http\ClientException;

/**
 * The specified multipart upload does not exist. The upload ID might be invalid, or the multipart upload might have
 * been aborted or completed.
 */
final class NoSuchUploadException extends ClientException
{
}
