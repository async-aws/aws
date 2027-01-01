# Change Log

## NOT RELEASED

### Added

- AWS api-change: Amazon Kinesis Data Streams now supports service managed record distribution for on demand streams. Set the record distribution strategy to AUTO to evenly distribute records across shards. Configure it at stream creation with CreateStream or update anytime with UpdateStreamRecordDistributionStrategy
- AWS api-change: Adds `queueCount` property to Streams.
- Support FIPS endpoints in all regions, with `fips-<region>` or `<region>-fips`.

### Dependency bumped

- Require `async-aws/core` 1.31 or later.

### Changed

- Use `NextToken` instead of `HasMoreStreams` to find the last page of `ListStreams`.
- Change default timeout of waiters `streamExists` and `streamNotExists` from 180 to 300 seconds.

## 3.6.0

### Added

- AWS api-change: Adds ChannelCount in Amazon Kinesis Data Streams.
- AWS api-change: Amazon Kinesis Data Streams now supports a dry run feature for data-plane APIs to validate the permissions and request parameters. If all checks complete successfully, the API returns a 'DryRunOperationException', confirming the request would have succeeded without the 'DryRun' parameter.

### Changed

- Throw `UnparsableResponse` instead of a `TypeError` when a required timestamp cannot be parsed
- AWS enhancement: Documentation updates.

## 3.5.0

### Added

- AWS api-change: Adds StreamId parameter to AWS Kinesis Data Streams APIs that is reserved for future use.

### Changed

- Remove redundant ext-json requirement

## 3.4.0

### Added

- Add `UNKNOWN_TO_SDK` value to enums that is used when the API returns an value that is not (or not yet) known by the AsyncAws
- AWS api-change: Added `us-isob-west-1` region
- AWS api-change: Adds support for record sizes up to 10MiB and introduces new UpdateMaxRecordSize API to modify stream record size limits. Adds record size parameters to existing CreateStream and DescribeStreamSummary APIs for request and response payloads respectively.
- AWS api-change: Adds support to configure warm throughput for on-demand streams in new UpdateStreamWarmThroughput API and existing CreateStream API and UpdateStreamMode API.
- AWS api-change: Added `eusc-de-east-1` region

### Dependency bumped

- Drop support for PHP versions lower than 8.2

### Changed

- Apply new CodingStandard from latest php-cs-fixer.
- AWS enhancement: Documentation updates.
- Use a more stable sorting for the list of generated region metadata

## 3.3.0

### Added

- AWS api-change: added `eu-isoe-west-1` region
- AWS api-change: Amazon KDS now supports tagging and attribute-based access control (ABAC) for enhanced fan-out consumers.

### Changed

- Sort exception alphabetically.

## 3.2.0

### Added

- AWS api-change: Added `us-isof-east-1` and `us-isof-south-1` regions

## 3.1.1

### Changed

- use strict comparison `null !==` instead of `!`

## 3.1.0

### Added

- AWS api-change: This release includes support to add tags when creating a stream

### Changed

- Enable compiler optimization for the `sprintf` function.

## 3.0.3

### Changed

- Add `Accept: application/json` header in request to fix incompatibility with 3rd party providers

## 3.0.2

### Changed

- AWS enhancement: Documentation updates.

## 3.0.1

### Changed

- Allow passing explicit null values for optional fields of input objects
- AWS enhancement: Documentation updates.

## 3.0.0

### BC-BREAK

- The return type for `\AsyncAws\Kinesis\Result\GetRecordsOutput::getMillisBehindLatest` uses `int` instead of `string` to reflect the AWS type.

### Added

- Avoid overriding the exception message with the raw message
- Use int as the PHP representation of long fields in generated code

### Changed

- Improve parameter type and return type in phpdoc

## 2.0.0

### BC-BREAK

- BC BREAK: `listStreams` now yield over stream names AND descriptions

### Added

- AWS api-change: Added StreamARN parameter for Kinesis Data Streams APIs. Added a new opaque pagination token for ListStreams. SDKs will auto-generate Account Endpoint when accessing Kinesis Data Streams.
- AWS api-change: added `fips-us-gov-east-1` and `fips-us-gov-west-1` regions

### Fixed

- Timestamp format

## 1.1.0

### Added

- AWS api-change: Added `us-iso-west-1` region
- AWS api-change: Use specific configuration for `us` regions
- AWS api-change: Amazon Kinesis Data Streams now supports on demand streams.

## 1.0.0

### Fixed

- Handle not-defined array properties

## 0.1.0

First version
