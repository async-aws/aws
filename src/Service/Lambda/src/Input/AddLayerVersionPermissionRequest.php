<?php

namespace AsyncAws\Lambda\Input;

use AsyncAws\Core\Exception\InvalidArgument;
use AsyncAws\Core\Input;
use AsyncAws\Core\Request;
use AsyncAws\Core\Stream\StreamFactory;

final class AddLayerVersionPermissionRequest extends Input
{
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
     * The version number.
     *
     * @required
     *
     * @var int|null
     */
    private $versionNumber;

    /**
     * An identifier that distinguishes the policy from others on the same layer version.
     *
     * @required
     *
     * @var string|null
     */
    private $statementId;

    /**
     * The API action that grants access to the layer. For example, `lambda:GetLayerVersion`.
     *
     * @required
     *
     * @var string|null
     */
    private $action;

    /**
     * An account ID, or `*` to grant layer usage permission to all accounts in an organization, or all Amazon Web Services
     * accounts (if `organizationId` is not specified). For the last case, make sure that you really do want all Amazon Web
     * Services accounts to have usage permission to this layer.
     *
     * @required
     *
     * @var string|null
     */
    private $principal;

    /**
     * With the principal set to `*`, grant permission to all accounts in the specified organization.
     *
     * @var string|null
     */
    private $organizationId;

    /**
     * Only update the policy if the revision ID matches the ID specified. Use this option to avoid modifying a policy that
     * has changed since you last read it.
     *
     * @var string|null
     */
    private $revisionId;

    /**
     * @param array{
     *   LayerName?: string,
     *   VersionNumber?: int,
     *   StatementId?: string,
     *   Action?: string,
     *   Principal?: string,
     *   OrganizationId?: string|null,
     *   RevisionId?: string|null,
     *   '@region'?: string|null,
     * } $input
     */
    public function __construct(array $input = [])
    {
        $this->layerName = $input['LayerName'] ?? null;
        $this->versionNumber = $input['VersionNumber'] ?? null;
        $this->statementId = $input['StatementId'] ?? null;
        $this->action = $input['Action'] ?? null;
        $this->principal = $input['Principal'] ?? null;
        $this->organizationId = $input['OrganizationId'] ?? null;
        $this->revisionId = $input['RevisionId'] ?? null;
        parent::__construct($input);
    }

    /**
     * @param array{
     *   LayerName?: string,
     *   VersionNumber?: int,
     *   StatementId?: string,
     *   Action?: string,
     *   Principal?: string,
     *   OrganizationId?: string|null,
     *   RevisionId?: string|null,
     *   '@region'?: string|null,
     * }|AddLayerVersionPermissionRequest $input
     */
    public static function create($input): self
    {
        return $input instanceof self ? $input : new self($input);
    }

    public function getAction(): ?string
    {
        return $this->action;
    }

    public function getLayerName(): ?string
    {
        return $this->layerName;
    }

    public function getOrganizationId(): ?string
    {
        return $this->organizationId;
    }

    public function getPrincipal(): ?string
    {
        return $this->principal;
    }

    public function getRevisionId(): ?string
    {
        return $this->revisionId;
    }

    public function getStatementId(): ?string
    {
        return $this->statementId;
    }

    public function getVersionNumber(): ?int
    {
        return $this->versionNumber;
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
        if (null !== $this->revisionId) {
            $query['RevisionId'] = $this->revisionId;
        }

        // Prepare URI
        $uri = [];
        if (null === $v = $this->layerName) {
            throw new InvalidArgument(\sprintf('Missing parameter "LayerName" for "%s". The value cannot be null.', __CLASS__));
        }
        $uri['LayerName'] = $v;
        if (null === $v = $this->versionNumber) {
            throw new InvalidArgument(\sprintf('Missing parameter "VersionNumber" for "%s". The value cannot be null.', __CLASS__));
        }
        $uri['VersionNumber'] = (string) $v;
        $uriString = '/2018-10-31/layers/' . rawurlencode($uri['LayerName']) . '/versions/' . rawurlencode($uri['VersionNumber']) . '/policy';

        // Prepare Body
        $bodyPayload = $this->requestBody();
        $body = empty($bodyPayload) ? '{}' : json_encode($bodyPayload, 4194304);

        // Return the Request
        return new Request('POST', $uriString, $query, $headers, StreamFactory::create($body));
    }

    public function setAction(?string $value): self
    {
        $this->action = $value;

        return $this;
    }

    public function setLayerName(?string $value): self
    {
        $this->layerName = $value;

        return $this;
    }

    public function setOrganizationId(?string $value): self
    {
        $this->organizationId = $value;

        return $this;
    }

    public function setPrincipal(?string $value): self
    {
        $this->principal = $value;

        return $this;
    }

    public function setRevisionId(?string $value): self
    {
        $this->revisionId = $value;

        return $this;
    }

    public function setStatementId(?string $value): self
    {
        $this->statementId = $value;

        return $this;
    }

    public function setVersionNumber(?int $value): self
    {
        $this->versionNumber = $value;

        return $this;
    }

    private function requestBody(): array
    {
        $payload = [];

        if (null === $v = $this->statementId) {
            throw new InvalidArgument(\sprintf('Missing parameter "StatementId" for "%s". The value cannot be null.', __CLASS__));
        }
        $payload['StatementId'] = $v;
        if (null === $v = $this->action) {
            throw new InvalidArgument(\sprintf('Missing parameter "Action" for "%s". The value cannot be null.', __CLASS__));
        }
        $payload['Action'] = $v;
        if (null === $v = $this->principal) {
            throw new InvalidArgument(\sprintf('Missing parameter "Principal" for "%s". The value cannot be null.', __CLASS__));
        }
        $payload['Principal'] = $v;
        if (null !== $v = $this->organizationId) {
            $payload['OrganizationId'] = $v;
        }

        return $payload;
    }
}
