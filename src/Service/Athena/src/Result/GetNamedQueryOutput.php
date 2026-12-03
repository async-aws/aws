<?php

namespace AsyncAws\Athena\Result;

use AsyncAws\Athena\Enum\CompatibilityConfidence;
use AsyncAws\Athena\Enum\CompatibilityStatus;
use AsyncAws\Athena\ValueObject\NamedQuery;
use AsyncAws\Athena\ValueObject\NamedQueryCompatibilityResult;
use AsyncAws\Core\Response;
use AsyncAws\Core\Result;

class GetNamedQueryOutput extends Result
{
    /**
     * Information about the query.
     *
     * @var NamedQuery|null
     */
    private $namedQuery;

    public function getNamedQuery(): ?NamedQuery
    {
        $this->initialize();

        return $this->namedQuery;
    }

    protected function populateResult(Response $response): void
    {
        $data = $response->toArray();

        $this->namedQuery = empty($data['NamedQuery']) ? null : $this->populateResultNamedQuery($data['NamedQuery']);
    }

    private function populateResultNamedQuery(array $json): NamedQuery
    {
        return new NamedQuery([
            'Name' => (string) $json['Name'],
            'Description' => isset($json['Description']) ? (string) $json['Description'] : null,
            'Database' => (string) $json['Database'],
            'QueryString' => (string) $json['QueryString'],
            'NamedQueryId' => isset($json['NamedQueryId']) ? (string) $json['NamedQueryId'] : null,
            'WorkGroup' => isset($json['WorkGroup']) ? (string) $json['WorkGroup'] : null,
            'CompatibilityResult' => empty($json['CompatibilityResult']) ? null : $this->populateResultNamedQueryCompatibilityResult($json['CompatibilityResult']),
        ]);
    }

    private function populateResultNamedQueryCompatibilityResult(array $json): NamedQueryCompatibilityResult
    {
        return new NamedQueryCompatibilityResult([
            'Id' => isset($json['Id']) ? (string) $json['Id'] : null,
            'TargetQuery' => isset($json['TargetQuery']) ? (string) $json['TargetQuery'] : null,
            'Status' => isset($json['Status']) ? (!CompatibilityStatus::exists((string) $json['Status']) ? CompatibilityStatus::UNKNOWN_TO_SDK : (string) $json['Status']) : null,
            'Confidence' => isset($json['Confidence']) ? (!CompatibilityConfidence::exists((string) $json['Confidence']) ? CompatibilityConfidence::UNKNOWN_TO_SDK : (string) $json['Confidence']) : null,
            'ResultSummary' => isset($json['ResultSummary']) ? (string) $json['ResultSummary'] : null,
        ]);
    }
}
