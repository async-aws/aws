# Change Log

## NOT RELEASED

### Added

- AWS api-change: Added support for Athena System Tables which writes Athena usage data to AWS S3 managed tables in Apache Iceberg format.
- AWS api-change: Adds an optional AttributesToGet parameter to ListDatabases and ListTableMetadata to return only requested database or table names (and table types) from the AWS Glue Data Catalog, reducing response time for large catalogs.
- AWS api-change: Added the `EngineVersion` parameter to `StartQueryExecution` to override the workgroup engine version for a single query.
- AWS api-change: Added DuckDB compatibility information to `QueryExecution` (`CompatibilityResult`, `CompatibilityContext`, `EngineConfiguration`) and to `NamedQuery` (`CompatibilityResult`), and `DpuConsumedInMillis` to `QueryExecutionStatistics`.
- Support FIPS endpoints in all regions, with `fips-<region>` or `<region>-fips`.

### Dependency bumped

- Require `async-aws/core` 1.31 or later.

### Changed

- AWS api-change: Athena now uses the REST-JSON protocol instead of JSON-RPC. This requires `async-aws/core` 1.28 or later.

### Fixed

- Fix endpoint of the Chinese, isolated and sovereign regions which were not listed in the client.

## 3.5.2

### Fixed

- Fix typos.

## 3.5.1

### Changed

- AWS enhancement: Documentation updates.
- Remove redundant ext-json requirement

## 3.5.0

### Added

- Add `UNKNOWN_TO_SDK` value to enums that is used when the API returns an value that is not (or not yet) known by the AsyncAws
- AWS api-change: Introduces Spark workgroup features including log persistence, S3/CloudWatch delivery, UI and History Server APIs, and SparkConnect 3.5.6 support. Adds DPU usage limits at workgroup and query levels as well as DPU usage tracking for Capacity Reservation queries to optimize performance and costs.
- AWS api-change: Added `eusc-de-east-1` region

### Dependency bumped

- Drop support for PHP versions lower than 8.2

### Changed

- Apply new CodingStandard from latest php-cs-fixer.
- Use a more stable sorting for the list of generated region metadata

## 3.4.0

### Added

- AWS api-change: Add support for the managed query result in the workgroup APIs. The managed query result configuration enables users to store query results to Athena owned storage.

## 3.3.0

### Added

- AWS api-change: Added `eu-isoe-west-1` region
- AWS api-change: rewrite declaration of regions

### Changed

- AWS enhancement: Documentation updates.

### Fixed

- Fix the lowest bound for the `symfony/polyfill-uuid` requirement

## 3.2.0

### Added

- AWS api-change: Added `us-isof-east-1` and `us-isof-south-1` regions

## 3.1.0

### Added

- AWS api-change: Add FEDERATED type to CreateDataCatalog. This creates Athena Data Catalog, AWS Lambda connector, and AWS Glue connection. Create/DeleteDataCatalog returns DataCatalog. Add Status, ConnectionType, and Error to DataCatalog and DataCatalogSummary. Add DeleteCatalogOnly to delete Athena Catalog only.
- AWS api-change: Added `ap-southeast-5` region

## 3.0.0

### BC-BREAK

- AWS api-change: Removing FEDERATED from Create/List/Delete/GetDataCatalog API

### Changed

- use strict comparison `null !==` instead of `!`

## 2.3.0

### Added

- AWS api-change: Added `fips-ca-central-1` and `fips-ca-west-1` regions.
- AWS api-change: List/Get/Update/Delete/CreateDataCatalog now integrate with AWS Glue connections. Users can create a Glue connection through Athena or use a Glue connection to define their Athena federated parameters.

### Changed

- Enable compiler optimization for the `sprintf` function.

## 2.2.1

### Changed

- Add `Accept: application/json` header in request to fix incompatibility with 3rd party providers
- AWS enhancement: Documentation updates.

## 2.2.0

### Added

- AWS api-change: Added `ca-west-1` region

## 2.1.1

### Changed

- AWS enhancement: Documentation updates.

## 2.1.0

### Added

- Added `il-central-1` region
- AWS api-change: Adding SerivicePreProcessing time metric
- AWS api-change: Adding IdentityCenter enabled request for interactive query

### Changed

- Allow passing explicit null values for optional fields of input objects

## 2.0.0

### BC-BREAK

- The return type for `\AsyncAws\Athena\Result\GetQueryResultsOutput::getUpdateCount` uses `int` instead of `string` to reflect the AWS type.
- The return type for `\AsyncAws\Athena\ValueObject\CalculationStatistics::getDpuExecutionInMillis` uses `int` instead of `string` to reflect the AWS type.
- The return type for the methods `getDataScannedInBytes`, `getEngineExecutionTimeInMillis`, `getQueryPlanningTimeInMillis`, `getQueryQueueTimeInMillis`, `getServiceProcessingTimeInMillis` and `getTotalExecutionTimeInMillis` of `\AsyncAws\Athena\ValueObject\QueryExecutionStatistics` uses `int` instead of `string` to reflect the AWS type.
- The return type for `\AsyncAws\Athena\ValueObject\SessionConfiguration::getIdleTimeoutSeconds` uses `int` instead of `string` to reflect the AWS type.
- The return type for `\AsyncAws\Athena\ValueObject\SessionStatistics::getDpuExecutionInMillis` uses `int` instead of `string` to reflect the AWS type.
- The return type for `\AsyncAws\Athena\ValueObject\WorkGroupConfiguration::getBytesScannedCutoffPerQuery` uses `int` instead of `string` to reflect the AWS type.

### Added

- Added `me-central-1` region
- AWS api-change: Add support for the `ap-south-2`, `ap-southeast-4`, `eu-central-2` and `eu-south-2` regions
- Avoid overriding the exception message with the raw message
- Use int as the PHP representation of long fields in generated code

### Changed

- Improve parameter type and return type in phpdoc

## 1.0.0

### Added

- Added `us-iso-east-1` region
- AWS enhancement: Documentation updates.
- AWS api-change: This release includes support for using Apache Spark in Amazon Athena.

## 0.1.0

First version
