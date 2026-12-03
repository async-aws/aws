<?php

namespace AsyncAws\Route53\ValueObject;

use AsyncAws\Route53\Enum\FeatureEnablement;

/**
 * The status of Change History for the hosted zone.
 */
final class ChangeHistoryFeature
{
    /**
     * Indicates whether Change History is turned on for the hosted zone. Valid values are the following:
     *
     * - `ENABLED`: Change History is turned on for the hosted zone.
     * - `DISABLED`: Change History is turned off for the hosted zone.
     *
     * Route 53 turns Change History on or off when the hosted zone moves to or from a tier that includes it.
     *
     * @var FeatureEnablement::*|null
     */
    private $status;

    /**
     * The earliest date and time from which you can read the change history of the hosted zone. Route 53 returns this value
     * only when `Status` is `ENABLED`.
     *
     * @var \DateTimeImmutable|null
     */
    private $retentionStartsAt;

    /**
     * @param array{
     *   Status?: FeatureEnablement::*|null,
     *   RetentionStartsAt?: \DateTimeImmutable|null,
     * } $input
     */
    public function __construct(array $input)
    {
        $this->status = $input['Status'] ?? null;
        $this->retentionStartsAt = $input['RetentionStartsAt'] ?? null;
    }

    /**
     * @param array{
     *   Status?: FeatureEnablement::*|null,
     *   RetentionStartsAt?: \DateTimeImmutable|null,
     * }|ChangeHistoryFeature $input
     */
    public static function create($input): self
    {
        return $input instanceof self ? $input : new self($input);
    }

    public function getRetentionStartsAt(): ?\DateTimeImmutable
    {
        return $this->retentionStartsAt;
    }

    /**
     * @return FeatureEnablement::*|null
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }
}
