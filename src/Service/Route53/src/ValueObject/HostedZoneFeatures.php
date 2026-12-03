<?php

namespace AsyncAws\Route53\ValueObject;

use AsyncAws\Route53\Enum\AcceleratedRecoveryStatus;
use AsyncAws\Route53\Enum\FeatureStatus;

/**
 * Represents the features configuration for a hosted zone, including the status of various features and any associated
 * failure reasons.
 */
final class HostedZoneFeatures
{
    /**
     * The current status of accelerated recovery for the hosted zone.
     *
     * @var AcceleratedRecoveryStatus::*|null
     */
    private $acceleratedRecoveryStatus;

    /**
     * The current status of public DNS fallback for the hosted zone. Valid values:
     *
     * - `ENABLED`: Public DNS fallback is enabled.
     * - `DISABLED`: Public DNS fallback is disabled.
     * - `ENABLING`: A request to enable public DNS fallback is still propagating.
     * - `DISABLING`: A request to disable public DNS fallback is still propagating.
     *
     * @var FeatureStatus::*|null
     */
    private $publicDnsFallbackStatus;

    /**
     * The status of Change History for the hosted zone, and the earliest time from which you can read its change history.
     *
     * @var ChangeHistoryFeature|null
     */
    private $changeHistory;

    /**
     * Information about any failures that occurred when attempting to enable or configure features for the hosted zone.
     *
     * @var HostedZoneFailureReasons|null
     */
    private $failureReasons;

    /**
     * The name and status of each Change Guardrail for the hosted zone. For the guardrail names and statuses, see
     * `ChangeGuardrail`.
     *
     * @var ChangeGuardrail[]|null
     */
    private $changeGuardrails;

    /**
     * @param array{
     *   AcceleratedRecoveryStatus?: AcceleratedRecoveryStatus::*|null,
     *   PublicDNSFallbackStatus?: FeatureStatus::*|null,
     *   ChangeHistory?: ChangeHistoryFeature|array|null,
     *   FailureReasons?: HostedZoneFailureReasons|array|null,
     *   ChangeGuardrails?: array<ChangeGuardrail|array>|null,
     * } $input
     */
    public function __construct(array $input)
    {
        $this->acceleratedRecoveryStatus = $input['AcceleratedRecoveryStatus'] ?? null;
        $this->publicDnsFallbackStatus = $input['PublicDNSFallbackStatus'] ?? null;
        $this->changeHistory = isset($input['ChangeHistory']) ? ChangeHistoryFeature::create($input['ChangeHistory']) : null;
        $this->failureReasons = isset($input['FailureReasons']) ? HostedZoneFailureReasons::create($input['FailureReasons']) : null;
        $this->changeGuardrails = isset($input['ChangeGuardrails']) ? array_map([ChangeGuardrail::class, 'create'], $input['ChangeGuardrails']) : null;
    }

    /**
     * @param array{
     *   AcceleratedRecoveryStatus?: AcceleratedRecoveryStatus::*|null,
     *   PublicDNSFallbackStatus?: FeatureStatus::*|null,
     *   ChangeHistory?: ChangeHistoryFeature|array|null,
     *   FailureReasons?: HostedZoneFailureReasons|array|null,
     *   ChangeGuardrails?: array<ChangeGuardrail|array>|null,
     * }|HostedZoneFeatures $input
     */
    public static function create($input): self
    {
        return $input instanceof self ? $input : new self($input);
    }

    /**
     * @return AcceleratedRecoveryStatus::*|null
     */
    public function getAcceleratedRecoveryStatus(): ?string
    {
        return $this->acceleratedRecoveryStatus;
    }

    /**
     * @return ChangeGuardrail[]
     */
    public function getChangeGuardrails(): array
    {
        return $this->changeGuardrails ?? [];
    }

    public function getChangeHistory(): ?ChangeHistoryFeature
    {
        return $this->changeHistory;
    }

    public function getFailureReasons(): ?HostedZoneFailureReasons
    {
        return $this->failureReasons;
    }

    /**
     * @return FeatureStatus::*|null
     */
    public function getPublicDnsFallbackStatus(): ?string
    {
        return $this->publicDnsFallbackStatus;
    }
}
