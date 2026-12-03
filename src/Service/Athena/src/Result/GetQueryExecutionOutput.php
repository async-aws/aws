<?php

namespace AsyncAws\Athena\Result;

use AsyncAws\Athena\Enum\AuthenticationType;
use AsyncAws\Athena\Enum\CompatibilityConfidence;
use AsyncAws\Athena\Enum\CompatibilityStatus;
use AsyncAws\Athena\Enum\EncryptionOption;
use AsyncAws\Athena\Enum\QueryExecutionState;
use AsyncAws\Athena\Enum\S3AclOption;
use AsyncAws\Athena\Enum\StatementType;
use AsyncAws\Athena\ValueObject\AclConfiguration;
use AsyncAws\Athena\ValueObject\AthenaError;
use AsyncAws\Athena\ValueObject\Classification;
use AsyncAws\Athena\ValueObject\CompatibilityContext;
use AsyncAws\Athena\ValueObject\CompatibilityResult;
use AsyncAws\Athena\ValueObject\EncryptionConfiguration;
use AsyncAws\Athena\ValueObject\EngineConfiguration;
use AsyncAws\Athena\ValueObject\EngineVersion;
use AsyncAws\Athena\ValueObject\ManagedQueryResultsConfiguration;
use AsyncAws\Athena\ValueObject\ManagedQueryResultsEncryptionConfiguration;
use AsyncAws\Athena\ValueObject\QueryExecution;
use AsyncAws\Athena\ValueObject\QueryExecutionContext;
use AsyncAws\Athena\ValueObject\QueryExecutionStatistics;
use AsyncAws\Athena\ValueObject\QueryExecutionStatus;
use AsyncAws\Athena\ValueObject\QueryResultsS3AccessGrantsConfiguration;
use AsyncAws\Athena\ValueObject\ResultConfiguration;
use AsyncAws\Athena\ValueObject\ResultReuseByAgeConfiguration;
use AsyncAws\Athena\ValueObject\ResultReuseConfiguration;
use AsyncAws\Athena\ValueObject\ResultReuseInformation;
use AsyncAws\Core\Response;
use AsyncAws\Core\Result;

class GetQueryExecutionOutput extends Result
{
    /**
     * Information about the query execution.
     *
     * @var QueryExecution|null
     */
    private $queryExecution;

    public function getQueryExecution(): ?QueryExecution
    {
        $this->initialize();

        return $this->queryExecution;
    }

    protected function populateResult(Response $response): void
    {
        $data = $response->toArray();

        $this->queryExecution = empty($data['QueryExecution']) ? null : $this->populateResultQueryExecution($data['QueryExecution']);
    }

    private function populateResultAclConfiguration(array $json): AclConfiguration
    {
        return new AclConfiguration([
            'S3AclOption' => !S3AclOption::exists((string) $json['S3AclOption']) ? S3AclOption::UNKNOWN_TO_SDK : (string) $json['S3AclOption'],
        ]);
    }

    private function populateResultAthenaError(array $json): AthenaError
    {
        return new AthenaError([
            'ErrorCategory' => isset($json['ErrorCategory']) ? (int) $json['ErrorCategory'] : null,
            'ErrorType' => isset($json['ErrorType']) ? (int) $json['ErrorType'] : null,
            'Retryable' => isset($json['Retryable']) ? filter_var($json['Retryable'], \FILTER_VALIDATE_BOOLEAN) : null,
            'ErrorMessage' => isset($json['ErrorMessage']) ? (string) $json['ErrorMessage'] : null,
        ]);
    }

    private function populateResultClassification(array $json): Classification
    {
        return new Classification([
            'Name' => isset($json['Name']) ? (string) $json['Name'] : null,
            'Properties' => !isset($json['Properties']) ? null : $this->populateResultParametersMap($json['Properties']),
        ]);
    }

    /**
     * @return Classification[]
     */
    private function populateResultClassificationList(array $json): array
    {
        $items = [];
        foreach ($json as $item) {
            $items[] = $this->populateResultClassification($item);
        }

        return $items;
    }

    private function populateResultCompatibilityContext(array $json): CompatibilityContext
    {
        return new CompatibilityContext([
            'Id' => isset($json['Id']) ? (string) $json['Id'] : null,
            'SourceQueryExecutionId' => isset($json['SourceQueryExecutionId']) ? (string) $json['SourceQueryExecutionId'] : null,
            'SourceWorkGroup' => isset($json['SourceWorkGroup']) ? (string) $json['SourceWorkGroup'] : null,
        ]);
    }

    private function populateResultCompatibilityResult(array $json): CompatibilityResult
    {
        return new CompatibilityResult([
            'Id' => isset($json['Id']) ? (string) $json['Id'] : null,
            'TargetQuery' => isset($json['TargetQuery']) ? (string) $json['TargetQuery'] : null,
            'Status' => isset($json['Status']) ? (!CompatibilityStatus::exists((string) $json['Status']) ? CompatibilityStatus::UNKNOWN_TO_SDK : (string) $json['Status']) : null,
            'Confidence' => isset($json['Confidence']) ? (!CompatibilityConfidence::exists((string) $json['Confidence']) ? CompatibilityConfidence::UNKNOWN_TO_SDK : (string) $json['Confidence']) : null,
            'SourceQueryExecutionId' => isset($json['SourceQueryExecutionId']) ? (string) $json['SourceQueryExecutionId'] : null,
            'TargetQueryExecutionId' => isset($json['TargetQueryExecutionId']) ? (string) $json['TargetQueryExecutionId'] : null,
            'TargetQueryExecutionAttempts' => !isset($json['TargetQueryExecutionAttempts']) ? null : $this->populateResultTargetQueryAttemptsList($json['TargetQueryExecutionAttempts']),
            'ResultSummary' => isset($json['ResultSummary']) ? (string) $json['ResultSummary'] : null,
        ]);
    }

    private function populateResultEncryptionConfiguration(array $json): EncryptionConfiguration
    {
        return new EncryptionConfiguration([
            'EncryptionOption' => !EncryptionOption::exists((string) $json['EncryptionOption']) ? EncryptionOption::UNKNOWN_TO_SDK : (string) $json['EncryptionOption'],
            'KmsKey' => isset($json['KmsKey']) ? (string) $json['KmsKey'] : null,
        ]);
    }

    private function populateResultEngineConfiguration(array $json): EngineConfiguration
    {
        return new EngineConfiguration([
            'CoordinatorDpuSize' => isset($json['CoordinatorDpuSize']) ? (int) $json['CoordinatorDpuSize'] : null,
            'MaxConcurrentDpus' => isset($json['MaxConcurrentDpus']) ? (int) $json['MaxConcurrentDpus'] : null,
            'DefaultExecutorDpuSize' => isset($json['DefaultExecutorDpuSize']) ? (int) $json['DefaultExecutorDpuSize'] : null,
            'AdditionalConfigs' => !isset($json['AdditionalConfigs']) ? null : $this->populateResultParametersMap($json['AdditionalConfigs']),
            'SparkProperties' => !isset($json['SparkProperties']) ? null : $this->populateResultParametersMap($json['SparkProperties']),
            'Classifications' => !isset($json['Classifications']) ? null : $this->populateResultClassificationList($json['Classifications']),
        ]);
    }

    private function populateResultEngineVersion(array $json): EngineVersion
    {
        return new EngineVersion([
            'SelectedEngineVersion' => isset($json['SelectedEngineVersion']) ? (string) $json['SelectedEngineVersion'] : null,
            'EffectiveEngineVersion' => isset($json['EffectiveEngineVersion']) ? (string) $json['EffectiveEngineVersion'] : null,
        ]);
    }

    /**
     * @return string[]
     */
    private function populateResultExecutionParameters(array $json): array
    {
        $items = [];
        foreach ($json as $item) {
            $a = isset($item) ? (string) $item : null;
            if (null !== $a) {
                $items[] = $a;
            }
        }

        return $items;
    }

    private function populateResultManagedQueryResultsConfiguration(array $json): ManagedQueryResultsConfiguration
    {
        return new ManagedQueryResultsConfiguration([
            'Enabled' => filter_var($json['Enabled'], \FILTER_VALIDATE_BOOLEAN),
            'EncryptionConfiguration' => empty($json['EncryptionConfiguration']) ? null : $this->populateResultManagedQueryResultsEncryptionConfiguration($json['EncryptionConfiguration']),
        ]);
    }

    private function populateResultManagedQueryResultsEncryptionConfiguration(array $json): ManagedQueryResultsEncryptionConfiguration
    {
        return new ManagedQueryResultsEncryptionConfiguration([
            'KmsKey' => (string) $json['KmsKey'],
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function populateResultParametersMap(array $json): array
    {
        $items = [];
        foreach ($json as $name => $value) {
            $items[(string) $name] = (string) $value;
        }

        return $items;
    }

    private function populateResultQueryExecution(array $json): QueryExecution
    {
        return new QueryExecution([
            'QueryExecutionId' => isset($json['QueryExecutionId']) ? (string) $json['QueryExecutionId'] : null,
            'Query' => isset($json['Query']) ? (string) $json['Query'] : null,
            'StatementType' => isset($json['StatementType']) ? (!StatementType::exists((string) $json['StatementType']) ? StatementType::UNKNOWN_TO_SDK : (string) $json['StatementType']) : null,
            'ManagedQueryResultsConfiguration' => empty($json['ManagedQueryResultsConfiguration']) ? null : $this->populateResultManagedQueryResultsConfiguration($json['ManagedQueryResultsConfiguration']),
            'ResultConfiguration' => empty($json['ResultConfiguration']) ? null : $this->populateResultResultConfiguration($json['ResultConfiguration']),
            'ResultReuseConfiguration' => empty($json['ResultReuseConfiguration']) ? null : $this->populateResultResultReuseConfiguration($json['ResultReuseConfiguration']),
            'QueryExecutionContext' => empty($json['QueryExecutionContext']) ? null : $this->populateResultQueryExecutionContext($json['QueryExecutionContext']),
            'Status' => empty($json['Status']) ? null : $this->populateResultQueryExecutionStatus($json['Status']),
            'Statistics' => empty($json['Statistics']) ? null : $this->populateResultQueryExecutionStatistics($json['Statistics']),
            'WorkGroup' => isset($json['WorkGroup']) ? (string) $json['WorkGroup'] : null,
            'EngineVersion' => empty($json['EngineVersion']) ? null : $this->populateResultEngineVersion($json['EngineVersion']),
            'ExecutionParameters' => !isset($json['ExecutionParameters']) ? null : $this->populateResultExecutionParameters($json['ExecutionParameters']),
            'SubstatementType' => isset($json['SubstatementType']) ? (string) $json['SubstatementType'] : null,
            'QueryResultsS3AccessGrantsConfiguration' => empty($json['QueryResultsS3AccessGrantsConfiguration']) ? null : $this->populateResultQueryResultsS3AccessGrantsConfiguration($json['QueryResultsS3AccessGrantsConfiguration']),
            'EngineConfiguration' => empty($json['EngineConfiguration']) ? null : $this->populateResultEngineConfiguration($json['EngineConfiguration']),
            'CompatibilityResult' => empty($json['CompatibilityResult']) ? null : $this->populateResultCompatibilityResult($json['CompatibilityResult']),
            'CompatibilityContext' => empty($json['CompatibilityContext']) ? null : $this->populateResultCompatibilityContext($json['CompatibilityContext']),
        ]);
    }

    private function populateResultQueryExecutionContext(array $json): QueryExecutionContext
    {
        return new QueryExecutionContext([
            'Database' => isset($json['Database']) ? (string) $json['Database'] : null,
            'Catalog' => isset($json['Catalog']) ? (string) $json['Catalog'] : null,
        ]);
    }

    private function populateResultQueryExecutionStatistics(array $json): QueryExecutionStatistics
    {
        return new QueryExecutionStatistics([
            'EngineExecutionTimeInMillis' => isset($json['EngineExecutionTimeInMillis']) ? (int) $json['EngineExecutionTimeInMillis'] : null,
            'DataScannedInBytes' => isset($json['DataScannedInBytes']) ? (int) $json['DataScannedInBytes'] : null,
            'DataManifestLocation' => isset($json['DataManifestLocation']) ? (string) $json['DataManifestLocation'] : null,
            'TotalExecutionTimeInMillis' => isset($json['TotalExecutionTimeInMillis']) ? (int) $json['TotalExecutionTimeInMillis'] : null,
            'QueryQueueTimeInMillis' => isset($json['QueryQueueTimeInMillis']) ? (int) $json['QueryQueueTimeInMillis'] : null,
            'ServicePreProcessingTimeInMillis' => isset($json['ServicePreProcessingTimeInMillis']) ? (int) $json['ServicePreProcessingTimeInMillis'] : null,
            'QueryPlanningTimeInMillis' => isset($json['QueryPlanningTimeInMillis']) ? (int) $json['QueryPlanningTimeInMillis'] : null,
            'ServiceProcessingTimeInMillis' => isset($json['ServiceProcessingTimeInMillis']) ? (int) $json['ServiceProcessingTimeInMillis'] : null,
            'ResultReuseInformation' => empty($json['ResultReuseInformation']) ? null : $this->populateResultResultReuseInformation($json['ResultReuseInformation']),
            'DpuCount' => isset($json['DpuCount']) ? (float) $json['DpuCount'] : null,
            'DpuConsumedInMillis' => isset($json['DpuConsumedInMillis']) ? (int) $json['DpuConsumedInMillis'] : null,
        ]);
    }

    private function populateResultQueryExecutionStatus(array $json): QueryExecutionStatus
    {
        return new QueryExecutionStatus([
            'State' => isset($json['State']) ? (!QueryExecutionState::exists((string) $json['State']) ? QueryExecutionState::UNKNOWN_TO_SDK : (string) $json['State']) : null,
            'StateChangeReason' => isset($json['StateChangeReason']) ? (string) $json['StateChangeReason'] : null,
            'SubmissionDateTime' => isset($json['SubmissionDateTime']) && ($d = \DateTimeImmutable::createFromFormat('U.u', \sprintf('%.6F', $json['SubmissionDateTime']))) ? $d : null,
            'CompletionDateTime' => isset($json['CompletionDateTime']) && ($d = \DateTimeImmutable::createFromFormat('U.u', \sprintf('%.6F', $json['CompletionDateTime']))) ? $d : null,
            'AthenaError' => empty($json['AthenaError']) ? null : $this->populateResultAthenaError($json['AthenaError']),
        ]);
    }

    private function populateResultQueryResultsS3AccessGrantsConfiguration(array $json): QueryResultsS3AccessGrantsConfiguration
    {
        return new QueryResultsS3AccessGrantsConfiguration([
            'EnableS3AccessGrants' => filter_var($json['EnableS3AccessGrants'], \FILTER_VALIDATE_BOOLEAN),
            'CreateUserLevelPrefix' => isset($json['CreateUserLevelPrefix']) ? filter_var($json['CreateUserLevelPrefix'], \FILTER_VALIDATE_BOOLEAN) : null,
            'AuthenticationType' => !AuthenticationType::exists((string) $json['AuthenticationType']) ? AuthenticationType::UNKNOWN_TO_SDK : (string) $json['AuthenticationType'],
        ]);
    }

    private function populateResultResultConfiguration(array $json): ResultConfiguration
    {
        return new ResultConfiguration([
            'OutputLocation' => isset($json['OutputLocation']) ? (string) $json['OutputLocation'] : null,
            'EncryptionConfiguration' => empty($json['EncryptionConfiguration']) ? null : $this->populateResultEncryptionConfiguration($json['EncryptionConfiguration']),
            'ExpectedBucketOwner' => isset($json['ExpectedBucketOwner']) ? (string) $json['ExpectedBucketOwner'] : null,
            'AclConfiguration' => empty($json['AclConfiguration']) ? null : $this->populateResultAclConfiguration($json['AclConfiguration']),
        ]);
    }

    private function populateResultResultReuseByAgeConfiguration(array $json): ResultReuseByAgeConfiguration
    {
        return new ResultReuseByAgeConfiguration([
            'Enabled' => filter_var($json['Enabled'], \FILTER_VALIDATE_BOOLEAN),
            'MaxAgeInMinutes' => isset($json['MaxAgeInMinutes']) ? (int) $json['MaxAgeInMinutes'] : null,
        ]);
    }

    private function populateResultResultReuseConfiguration(array $json): ResultReuseConfiguration
    {
        return new ResultReuseConfiguration([
            'ResultReuseByAgeConfiguration' => empty($json['ResultReuseByAgeConfiguration']) ? null : $this->populateResultResultReuseByAgeConfiguration($json['ResultReuseByAgeConfiguration']),
        ]);
    }

    private function populateResultResultReuseInformation(array $json): ResultReuseInformation
    {
        return new ResultReuseInformation([
            'ReusedPreviousResult' => filter_var($json['ReusedPreviousResult'], \FILTER_VALIDATE_BOOLEAN),
        ]);
    }

    /**
     * @return string[]
     */
    private function populateResultTargetQueryAttemptsList(array $json): array
    {
        $items = [];
        foreach ($json as $item) {
            $a = isset($item) ? (string) $item : null;
            if (null !== $a) {
                $items[] = $a;
            }
        }

        return $items;
    }
}
