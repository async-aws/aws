<?php

namespace AsyncAws\Athena\Input;

use AsyncAws\Core\Exception\InvalidArgument;
use AsyncAws\Core\Input;
use AsyncAws\Core\Request;
use AsyncAws\Core\Stream\StreamFactory;

final class GetTableMetadataInput extends Input
{
    /**
     * The name of the data catalog that contains the database and table metadata to return.
     *
     * @required
     *
     * @var string|null
     */
    private $catalogName;

    /**
     * The name of the database that contains the table metadata to return.
     *
     * @required
     *
     * @var string|null
     */
    private $databaseName;

    /**
     * The name of the table for which metadata is returned.
     *
     * @required
     *
     * @var string|null
     */
    private $tableName;

    /**
     * The name of the workgroup for which the metadata is being fetched. Required if requesting an IAM Identity Center
     * enabled Glue Data Catalog.
     *
     * @var string|null
     */
    private $workGroup;

    /**
     * @param array{
     *   CatalogName?: string,
     *   DatabaseName?: string,
     *   TableName?: string,
     *   WorkGroup?: string|null,
     *   '@region'?: string|null,
     * } $input
     */
    public function __construct(array $input = [])
    {
        $this->catalogName = $input['CatalogName'] ?? null;
        $this->databaseName = $input['DatabaseName'] ?? null;
        $this->tableName = $input['TableName'] ?? null;
        $this->workGroup = $input['WorkGroup'] ?? null;
        parent::__construct($input);
    }

    /**
     * @param array{
     *   CatalogName?: string,
     *   DatabaseName?: string,
     *   TableName?: string,
     *   WorkGroup?: string|null,
     *   '@region'?: string|null,
     * }|GetTableMetadataInput $input
     */
    public static function create($input): self
    {
        return $input instanceof self ? $input : new self($input);
    }

    public function getCatalogName(): ?string
    {
        return $this->catalogName;
    }

    public function getDatabaseName(): ?string
    {
        return $this->databaseName;
    }

    public function getTableName(): ?string
    {
        return $this->tableName;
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
        if (null !== $this->workGroup) {
            $query['WorkGroup'] = $this->workGroup;
        }

        // Prepare URI
        $uri = [];
        if (null === $v = $this->catalogName) {
            throw new InvalidArgument(\sprintf('Missing parameter "CatalogName" for "%s". The value cannot be null.', __CLASS__));
        }
        $uri['CatalogName'] = $v;
        if (null === $v = $this->databaseName) {
            throw new InvalidArgument(\sprintf('Missing parameter "DatabaseName" for "%s". The value cannot be null.', __CLASS__));
        }
        $uri['DatabaseName'] = $v;
        if (null === $v = $this->tableName) {
            throw new InvalidArgument(\sprintf('Missing parameter "TableName" for "%s". The value cannot be null.', __CLASS__));
        }
        $uri['TableName'] = $v;
        $uriString = '/data-catalogs/' . rawurlencode($uri['CatalogName']) . '/databases/' . rawurlencode($uri['DatabaseName']) . '/tables/' . rawurlencode($uri['TableName']);

        // Prepare Body
        $body = '';

        // Return the Request
        return new Request('GET', $uriString, $query, $headers, StreamFactory::create($body));
    }

    public function setCatalogName(?string $value): self
    {
        $this->catalogName = $value;

        return $this;
    }

    public function setDatabaseName(?string $value): self
    {
        $this->databaseName = $value;

        return $this;
    }

    public function setTableName(?string $value): self
    {
        $this->tableName = $value;

        return $this;
    }

    public function setWorkGroup(?string $value): self
    {
        $this->workGroup = $value;

        return $this;
    }
}
