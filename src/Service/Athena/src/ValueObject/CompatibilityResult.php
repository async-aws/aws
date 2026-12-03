<?php

namespace AsyncAws\Athena\ValueObject;

use AsyncAws\Athena\Enum\CompatibilityConfidence;
use AsyncAws\Athena\Enum\CompatibilityStatus;

/**
 * The result of translating a query to DuckDB, and of validating the translated query, if performed.
 */
final class CompatibilityResult
{
    /**
     * The unique ID of the translation.
     *
     * @var string|null
     */
    private $id;

    /**
     * The translated query string for DuckDB.
     *
     * @var string|null
     */
    private $targetQuery;

    /**
     * The status of the translation, and of the validation if one was run. Valid values are `SUCCEEDED` and `FAILED`.
     *
     * @var CompatibilityStatus::*|null
     */
    private $status;

    /**
     * The confidence that the translated query is equivalent to the original query. Valid values are
     * `NO_TRANSLATION_NEEDED`, `TRANSLATED_TO_TARGET_DIALECT`, and `TRANSLATION_NEEDS_HUMAN_REVIEW`.
     *
     * @var CompatibilityConfidence::*|null
     */
    private $confidence;

    /**
     * The ID of a previous query execution whose translation result was reused for this query, if any.
     *
     * @var string|null
     */
    private $sourceQueryExecutionId;

    /**
     * The ID of the query execution that ran the translated query on DuckDB for validation.
     *
     * @var string|null
     */
    private $targetQueryExecutionId;

    /**
     * The IDs of all query executions that were attempted to validate the translated query on DuckDB. Present only when the
     * translated query was validated.
     *
     * @var string[]|null
     */
    private $targetQueryExecutionAttempts;

    /**
     * A JSON-formatted summary of the validation, including execution and data validation checks, the checks that passed
     * and failed, and the execution times of the original and translated queries.
     *
     * @var string|null
     */
    private $resultSummary;

    /**
     * @param array{
     *   Id?: string|null,
     *   TargetQuery?: string|null,
     *   Status?: CompatibilityStatus::*|null,
     *   Confidence?: CompatibilityConfidence::*|null,
     *   SourceQueryExecutionId?: string|null,
     *   TargetQueryExecutionId?: string|null,
     *   TargetQueryExecutionAttempts?: string[]|null,
     *   ResultSummary?: string|null,
     * } $input
     */
    public function __construct(array $input)
    {
        $this->id = $input['Id'] ?? null;
        $this->targetQuery = $input['TargetQuery'] ?? null;
        $this->status = $input['Status'] ?? null;
        $this->confidence = $input['Confidence'] ?? null;
        $this->sourceQueryExecutionId = $input['SourceQueryExecutionId'] ?? null;
        $this->targetQueryExecutionId = $input['TargetQueryExecutionId'] ?? null;
        $this->targetQueryExecutionAttempts = $input['TargetQueryExecutionAttempts'] ?? null;
        $this->resultSummary = $input['ResultSummary'] ?? null;
    }

    /**
     * @param array{
     *   Id?: string|null,
     *   TargetQuery?: string|null,
     *   Status?: CompatibilityStatus::*|null,
     *   Confidence?: CompatibilityConfidence::*|null,
     *   SourceQueryExecutionId?: string|null,
     *   TargetQueryExecutionId?: string|null,
     *   TargetQueryExecutionAttempts?: string[]|null,
     *   ResultSummary?: string|null,
     * }|CompatibilityResult $input
     */
    public static function create($input): self
    {
        return $input instanceof self ? $input : new self($input);
    }

    /**
     * @return CompatibilityConfidence::*|null
     */
    public function getConfidence(): ?string
    {
        return $this->confidence;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getResultSummary(): ?string
    {
        return $this->resultSummary;
    }

    public function getSourceQueryExecutionId(): ?string
    {
        return $this->sourceQueryExecutionId;
    }

    /**
     * @return CompatibilityStatus::*|null
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getTargetQuery(): ?string
    {
        return $this->targetQuery;
    }

    /**
     * @return string[]
     */
    public function getTargetQueryExecutionAttempts(): array
    {
        return $this->targetQueryExecutionAttempts ?? [];
    }

    public function getTargetQueryExecutionId(): ?string
    {
        return $this->targetQueryExecutionId;
    }
}
