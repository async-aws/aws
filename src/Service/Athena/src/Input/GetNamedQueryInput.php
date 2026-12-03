<?php

namespace AsyncAws\Athena\Input;

use AsyncAws\Core\Exception\InvalidArgument;
use AsyncAws\Core\Input;
use AsyncAws\Core\Request;
use AsyncAws\Core\Stream\StreamFactory;

final class GetNamedQueryInput extends Input
{
    /**
     * The unique ID of the query. Use ListNamedQueries to get query IDs.
     *
     * @required
     *
     * @var string|null
     */
    private $namedQueryId;

    /**
     * @param array{
     *   NamedQueryId?: string,
     *   '@region'?: string|null,
     * } $input
     */
    public function __construct(array $input = [])
    {
        $this->namedQueryId = $input['NamedQueryId'] ?? null;
        parent::__construct($input);
    }

    /**
     * @param array{
     *   NamedQueryId?: string,
     *   '@region'?: string|null,
     * }|GetNamedQueryInput $input
     */
    public static function create($input): self
    {
        return $input instanceof self ? $input : new self($input);
    }

    public function getNamedQueryId(): ?string
    {
        return $this->namedQueryId;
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
        if (null === $v = $this->namedQueryId) {
            throw new InvalidArgument(\sprintf('Missing parameter "NamedQueryId" for "%s". The value cannot be null.', __CLASS__));
        }
        $uri['NamedQueryId'] = $v;
        $uriString = '/named-queries/' . rawurlencode($uri['NamedQueryId']);

        // Prepare Body
        $body = '';

        // Return the Request
        return new Request('GET', $uriString, $query, $headers, StreamFactory::create($body));
    }

    public function setNamedQueryId(?string $value): self
    {
        $this->namedQueryId = $value;

        return $this;
    }
}
