<?php

namespace AsyncAws\Athena\Input;

use AsyncAws\Core\Exception\InvalidArgument;
use AsyncAws\Core\Input;
use AsyncAws\Core\Request;
use AsyncAws\Core\Stream\StreamFactory;

final class GetWorkGroupInput extends Input
{
    /**
     * The name of the workgroup.
     *
     * @required
     *
     * @var string|null
     */
    private $workGroup;

    /**
     * @param array{
     *   WorkGroup?: string,
     *   '@region'?: string|null,
     * } $input
     */
    public function __construct(array $input = [])
    {
        $this->workGroup = $input['WorkGroup'] ?? null;
        parent::__construct($input);
    }

    /**
     * @param array{
     *   WorkGroup?: string,
     *   '@region'?: string|null,
     * }|GetWorkGroupInput $input
     */
    public static function create($input): self
    {
        return $input instanceof self ? $input : new self($input);
    }

    public function getWorkGroup(): ?string
    {
        return $this->workGroup;
    }

    /**
     * @internal
     */
    public function request(): Request
    {
        // Prepare headers
        $headers = [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];

        // Prepare query
        $query = [];

        // Prepare URI
        $uri = [];
        if (null === $v = $this->workGroup) {
            throw new InvalidArgument(\sprintf('Missing parameter "WorkGroup" for "%s". The value cannot be null.', __CLASS__));
        }
        $uri['WorkGroup'] = $v;
        $uriString = '/workgroups/' . rawurlencode($uri['WorkGroup']);

        // Prepare Body
        $body = '';

        // Return the Request
        return new Request('GET', $uriString, $query, $headers, StreamFactory::create($body));
    }

    public function setWorkGroup(?string $value): self
    {
        $this->workGroup = $value;

        return $this;
    }
}
