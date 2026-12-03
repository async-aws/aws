<?php

namespace AsyncAws\Athena\ValueObject;

/**
 * Identifies the original query that a DuckDB query was translated from as part of a compatibility validation.
 */
final class CompatibilityContext
{
    /**
     * The unique ID of the translation.
     *
     * @var string|null
     */
    private $id;

    /**
     * The ID of the original query execution that was translated.
     *
     * @var string|null
     */
    private $sourceQueryExecutionId;

    /**
     * The name of the workgroup that ran the original query.
     *
     * @var string|null
     */
    private $sourceWorkGroup;

    /**
     * @param array{
     *   Id?: string|null,
     *   SourceQueryExecutionId?: string|null,
     *   SourceWorkGroup?: string|null,
     * } $input
     */
    public function __construct(array $input)
    {
        $this->id = $input['Id'] ?? null;
        $this->sourceQueryExecutionId = $input['SourceQueryExecutionId'] ?? null;
        $this->sourceWorkGroup = $input['SourceWorkGroup'] ?? null;
    }

    /**
     * @param array{
     *   Id?: string|null,
     *   SourceQueryExecutionId?: string|null,
     *   SourceWorkGroup?: string|null,
     * }|CompatibilityContext $input
     */
    public static function create($input): self
    {
        return $input instanceof self ? $input : new self($input);
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getSourceQueryExecutionId(): ?string
    {
        return $this->sourceQueryExecutionId;
    }

    public function getSourceWorkGroup(): ?string
    {
        return $this->sourceWorkGroup;
    }
}
