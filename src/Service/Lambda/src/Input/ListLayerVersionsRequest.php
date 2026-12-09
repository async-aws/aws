<?php

namespace AsyncAws\Lambda\Input;

use AsyncAws\Core\Exception\InvalidArgument;
use AsyncAws\Core\Input;
use AsyncAws\Core\Request;
use AsyncAws\Core\Stream\StreamFactory;
use AsyncAws\Lambda\Enum\Architecture;
use AsyncAws\Lambda\Enum\Runtime;

final class ListLayerVersionsRequest extends Input
{
    /**
     * The compatible instruction set architecture [^1].
     *
     * [^1]: https://docs.aws.amazon.com/lambda/latest/dg/foundation-arch.html
     *
     * @var Architecture::*|null
     */
    private $compatibleArchitecture;

    /**
     * A runtime identifier.
     *
     * The following list includes deprecated runtimes. For more information, see Runtime use after deprecation [^1].
     *
     * For a list of all currently supported runtimes, see Supported runtimes [^2].
     *
     * [^1]: https://docs.aws.amazon.com/lambda/latest/dg/lambda-runtimes.html#runtime-deprecation-levels
     * [^2]: https://docs.aws.amazon.com/lambda/latest/dg/lambda-runtimes.html#runtimes-supported
     *
     * @var Runtime::*|null
     */
    private $compatibleRuntime;

    /**
     * The name or Amazon Resource Name (ARN) of the layer. If you specify only the layer name, it is limited to 140
     * characters in length.
     *
     * @required
     *
     * @var string|null
     */
    private $layerName;

    /**
     * A pagination token returned by a previous call.
     *
     * @var string|null
     */
    private $marker;

    /**
     * The maximum number of versions to return.
     *
     * @var int|null
     */
    private $maxItems;

    /**
     * @param array{
     *   CompatibleArchitecture?: Architecture::*|null,
     *   CompatibleRuntime?: Runtime::*|null,
     *   LayerName?: string,
     *   Marker?: string|null,
     *   MaxItems?: int|null,
     *   '@region'?: string|null,
     * } $input
     */
    public function __construct(array $input = [])
    {
        $this->compatibleArchitecture = $input['CompatibleArchitecture'] ?? null;
        $this->compatibleRuntime = $input['CompatibleRuntime'] ?? null;
        $this->layerName = $input['LayerName'] ?? null;
        $this->marker = $input['Marker'] ?? null;
        $this->maxItems = $input['MaxItems'] ?? null;
        parent::__construct($input);
    }

    /**
     * @param array{
     *   CompatibleArchitecture?: Architecture::*|null,
     *   CompatibleRuntime?: Runtime::*|null,
     *   LayerName?: string,
     *   Marker?: string|null,
     *   MaxItems?: int|null,
     *   '@region'?: string|null,
     * }|ListLayerVersionsRequest $input
     */
    public static function create($input): self
    {
        return $input instanceof self ? $input : new self($input);
    }

    /**
     * @return Architecture::*|null
     */
    public function getCompatibleArchitecture(): ?string
    {
        return $this->compatibleArchitecture;
    }

    /**
     * @return Runtime::*|null
     */
    public function getCompatibleRuntime(): ?string
    {
        return $this->compatibleRuntime;
    }

    public function getLayerName(): ?string
    {
        return $this->layerName;
    }

    public function getMarker(): ?string
    {
        return $this->marker;
    }

    public function getMaxItems(): ?int
    {
        return $this->maxItems;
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
        if (null !== $this->compatibleArchitecture) {
            if (!Architecture::exists($this->compatibleArchitecture)) {
                /** @psalm-suppress NoValue */
                throw new InvalidArgument(\sprintf('Invalid parameter "CompatibleArchitecture" for "%s". The value "%s" is not a valid "Architecture".', __CLASS__, $this->compatibleArchitecture));
            }
            $query['CompatibleArchitecture'] = $this->compatibleArchitecture;
        }
        if (null !== $this->compatibleRuntime) {
            if (!Runtime::exists($this->compatibleRuntime)) {
                /** @psalm-suppress NoValue */
                throw new InvalidArgument(\sprintf('Invalid parameter "CompatibleRuntime" for "%s". The value "%s" is not a valid "Runtime".', __CLASS__, $this->compatibleRuntime));
            }
            $query['CompatibleRuntime'] = $this->compatibleRuntime;
        }
        if (null !== $this->marker) {
            $query['Marker'] = $this->marker;
        }
        if (null !== $this->maxItems) {
            $query['MaxItems'] = (string) $this->maxItems;
        }

        // Prepare URI
        $uri = [];
        if (null === $v = $this->layerName) {
            throw new InvalidArgument(\sprintf('Missing parameter "LayerName" for "%s". The value cannot be null.', __CLASS__));
        }
        $uri['LayerName'] = $v;
        $uriString = '/2018-10-31/layers/' . rawurlencode($uri['LayerName']) . '/versions';

        // Prepare Body
        $body = '';

        // Return the Request
        return new Request('GET', $uriString, $query, $headers, StreamFactory::create($body));
    }

    /**
     * @param Architecture::*|null $value
     */
    public function setCompatibleArchitecture(?string $value): self
    {
        $this->compatibleArchitecture = $value;

        return $this;
    }

    /**
     * @param Runtime::*|null $value
     */
    public function setCompatibleRuntime(?string $value): self
    {
        $this->compatibleRuntime = $value;

        return $this;
    }

    public function setLayerName(?string $value): self
    {
        $this->layerName = $value;

        return $this;
    }

    public function setMarker(?string $value): self
    {
        $this->marker = $value;

        return $this;
    }

    public function setMaxItems(?int $value): self
    {
        $this->maxItems = $value;

        return $this;
    }
}
