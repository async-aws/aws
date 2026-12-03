<?php

namespace AsyncAws\Athena\ValueObject;

use AsyncAws\Athena\Enum\CompatibilityConfidence;
use AsyncAws\Athena\Enum\CompatibilityStatus;

/**
 * The result of translating a named query to DuckDB.
 */
final class NamedQueryCompatibilityResult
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
     * The status of the translation. Valid values are `SUCCEEDED` and `FAILED`.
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
     * A JSON-formatted summary of the translation, including any validation checks that were run and their results.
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
     *   ResultSummary?: string|null,
     * } $input
     */
    public function __construct(array $input)
    {
        $this->id = $input['Id'] ?? null;
        $this->targetQuery = $input['TargetQuery'] ?? null;
        $this->status = $input['Status'] ?? null;
        $this->confidence = $input['Confidence'] ?? null;
        $this->resultSummary = $input['ResultSummary'] ?? null;
    }

    /**
     * @param array{
     *   Id?: string|null,
     *   TargetQuery?: string|null,
     *   Status?: CompatibilityStatus::*|null,
     *   Confidence?: CompatibilityConfidence::*|null,
     *   ResultSummary?: string|null,
     * }|NamedQueryCompatibilityResult $input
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
}
