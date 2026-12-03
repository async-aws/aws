<?php

namespace AsyncAws\Route53\ValueObject;

use AsyncAws\Core\Exception\InvalidArgument;
use AsyncAws\Route53\Enum\ChangeGuardrailName;
use AsyncAws\Route53\Enum\ChangeGuardrailStatus;

/**
 * A Change Guardrail and its status. A Change Guardrail checks each change to the records in a hosted zone, and rejects
 * the change if the check fails.
 *
 * When you submit a `ChangeResourceRecordSets` request, Route 53 checks each change against every guardrail that is
 * turned on. If a check fails, Route 53 rejects the whole request and returns an error that identifies the guardrail.
 * If every check passes, Route 53 applies the changes.
 *
 * For example, suppose that `ALIAS_TARGET_CHECK` is turned on, and an alias record points to `www.example.com`. If you
 * try to delete `www.example.com`, Route 53 rejects the request. To delete the record, first delete or change the alias
 * record.
 */
final class ChangeGuardrail
{
    /**
     * The name of the guardrail. Valid values are the following:
     *
     * - `NS_FORMAT_CHECK`:
     *
     *   This guardrail rejects an NS record whose value looks like a Route 53 name server but isn't one.
     * - `NS_DELEGATION_AUTHORITY_CHECK`:
     *
     *   This guardrail rejects an NS record that delegates a subdomain to Route 53 name servers that don't host it.
     *
     *   This guardrail applies only to public hosted zones.
     * - `NS_OCCLUSION_CHECK`:
     *
     *   This guardrail rejects a change that leaves records under a delegated subdomain, where resolvers never use them.
     * - `ALIAS_TARGET_CHECK`:
     *
     *   This guardrail rejects deleting a record that an alias record in the same hosted zone points to.
     * - `ACTIVE_RECORD_CHECK`:
     *
     *   This guardrail rejects deleting a record that still receives DNS queries, if no other record with the same name and
     *   type remains to answer them.
     * - `ACTIVE_DELEGATION_CHECK`:
     *
     *   This guardrail rejects deleting the NS record for a subdomain while resolvers are still referred to it.
     *
     * The tier of the hosted zone determines which guardrails it includes and which ones you can turn on.
     *
     * @var ChangeGuardrailName::*
     */
    private $name;

    /**
     * The status of the guardrail. Valid values are the following:
     *
     * - `ENABLED`:
     *
     *   `ENABLED` means that the guardrail is turned on.
     * - `DISABLED`:
     *
     *   `DISABLED` means that the guardrail is turned off.
     *
     * @var ChangeGuardrailStatus::*
     */
    private $status;

    /**
     * @param array{
     *   Name: ChangeGuardrailName::*,
     *   Status: ChangeGuardrailStatus::*,
     * } $input
     */
    public function __construct(array $input)
    {
        $this->name = $input['Name'] ?? $this->throwException(new InvalidArgument('Missing required field "Name".'));
        $this->status = $input['Status'] ?? $this->throwException(new InvalidArgument('Missing required field "Status".'));
    }

    /**
     * @param array{
     *   Name: ChangeGuardrailName::*,
     *   Status: ChangeGuardrailStatus::*,
     * }|ChangeGuardrail $input
     */
    public static function create($input): self
    {
        return $input instanceof self ? $input : new self($input);
    }

    /**
     * @return ChangeGuardrailName::*
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return ChangeGuardrailStatus::*
     */
    public function getStatus(): string
    {
        return $this->status;
    }

    /**
     * @internal
     */
    public function requestBody(\DOMElement $node, \DOMDocument $document): void
    {
        $v = $this->name;
        if (!ChangeGuardrailName::exists($v)) {
            /** @psalm-suppress NoValue */
            throw new InvalidArgument(\sprintf('Invalid parameter "Name" for "%s". The value "%s" is not a valid "ChangeGuardrailName".', __CLASS__, $v));
        }
        $node->appendChild($document->createElement('Name', $v));
        $v = $this->status;
        if (!ChangeGuardrailStatus::exists($v)) {
            /** @psalm-suppress NoValue */
            throw new InvalidArgument(\sprintf('Invalid parameter "Status" for "%s". The value "%s" is not a valid "ChangeGuardrailStatus".', __CLASS__, $v));
        }
        $node->appendChild($document->createElement('Status', $v));
    }

    /**
     * @return never
     */
    private function throwException(\Throwable $exception)
    {
        throw $exception;
    }
}
