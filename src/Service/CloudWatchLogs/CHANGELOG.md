# Change Log

## NOT RELEASED

### Added

- AWS api-change: Adds support for account-level retention policies in Amazon CloudWatch Logs. Customers can now use PutAccountPolicy with the new RETENTION POLICY type to set default log retention across all log groups in an account. Includes dry-run mode to preview the impact of policy changes before applying them.
- AWS api-change: Adds account-level retention policies with dry run preview and the Essentials log group class to Amazon CloudWatch Logs
- Support FIPS endpoints in all regions, with `fips-<region>` or `<region>-fips`.

### Dependency bumped

- Require `async-aws/core` 1.31 or later.

## 2.10.1

### Changed

- AWS enhancement: Documentation updates.

## 2.10.0

### Added

- AWS api-change: Added optional startFromHead parameter to FilterLogEvents enabling descending timestamp order (newest first) when set to false. Default true preserves existing ascending order. Reverse sorting requires a startTime on or after Jan 1, 2024.

## 2.9.0

### Added

- AWS api-change: Expose `bearerTokenAuthenticationEnabled` property in LogGroups

## 2.8.1

### Changed

- Remove redundant ext-json requirement

## 2.8.0

### Added

- Add `UNKNOWN_TO_SDK` value to enums that is used when the API returns an value that is not (or not yet) known by the AsyncAws
- AWS api-change: Added `us-isob-west-1` region
- AWS api-change: New CloudWatch Logs feature - LogGroup Deletion Protection, a capability that allows customers to safeguard their critical CloudWatch log groups from accidental or unintended deletion.
- AWS api-change: Added `eusc-de-east-1` region

### Dependency bumped

- Drop support for PHP versions lower than 8.2

### Changed

- AWS enhancement: Documentation updates.
- Apply new CodingStandard from latest php-cs-fixer.
- Use a more stable sorting for the list of generated region metadata

## 2.7.1

### Changed

- AWS enhancement: Documentation updates.

## 2.7.0

### Added

- AWS api-change: Added `eu-isoe-west-1` region
- AWS api-change: CloudWatch Logs supports "DELIVERY" log class. This log class is used only for delivering AWS Lambda logs to Amazon S3 or Amazon Data Firehose.

### Changed

- Sort exception alphabetically.
- AWS enhancement: Documentation updates.

## 2.6.0

### Added

- AWS api-change: Current declaration of rrgions

### Changed

- AWS enhancement: Documentation updates.

## 2.5.0

### Added

- AWS api-change: Added `us-isof-east-1` and `us-isof-south-1` regions

### Changed

- AWS enhancement: Documentation updates.

## 2.4.0

### Added

- AWS api-change: Added `ap-southeast-7` region
- AWS api-change: Added `mx-central-1` region

## 2.3.1

### Changed

- use strict comparison `null !==` instead of `!`
- AWS enhancement: Documentation updates.

## 2.3.0

### Added

- AWS api-change: Added `ap-southeast-5` region
- AWS api-change: This release introduces a new optional parameter: Entity, in PutLogEvents request

### Changed

- Enable compiler optimization for the `sprintf` function.
- AWS enhancement: Documentation updates.

## 2.2.1

### Changed

- Add `Accept: application/json` header in request to fix incompatibility with 3rd party providers

## 2.2.0

### Added

- AWS api-change: refine the list of available regions

### Changed

- AWS enhancement: Documentation updates.

## 2.1.1

### Changed

- AWS enhancement: Documentation updates.

## 2.1.0

### Added

- AWS api-change: Added LogGroupClass attribute for LogGroups to classify loggroup as Standard loggroup with all capabilities or InfrequentAccess loggroup with limited capabilities.

### Changed

- Allow passing explicit null values for optional fields of input objects
- AWS enhancement: Documentation updates.

## 2.0.0

### BC-BREAK

- The type for `\AsyncAws\CloudWatchLogs\Input\FilterLogEventsRequest::getEndTime`, `\AsyncAws\CloudWatchLogs\Input\FilterLogEventsRequest::getStartTime`, `\AsyncAws\CloudWatchLogs\Input\FilterLogEventsRequest::setEndTime` and `\AsyncAws\CloudWatchLogs\Input\FilterLogEventsRequest::setStartTime` uses `int` instead of `string` to reflect the AWS type.
- The return type for the methods `getIngestionTime` and `getTimestamp` of `\AsyncAws\CloudWatchLogs\ValueObject\FilteredLogEvent` uses `int` instead of `string` to reflect the AWS type.
- The return type for `\AsyncAws\CloudWatchLogs\ValueObject\InputLogEvent::getTimestamp` uses `int` instead of `string` to reflect the AWS type.
- The return type for the methods `getCreationTime`, `getFirstEventTimestamp`, `getLastEventTimestamp`, `getLastIngestionTime` and `getStoredBytes` of `\AsyncAws\CloudWatchLogs\ValueObject\LogStream` uses `int` instead of `string` to reflect the AWS type.

### Changed

- Improve parameter type and return type in phpdoc

## 1.6.0

### Added

- Added `createLogStream` operation
- AWS enhancement: Documentation updates.
- AWS api-change: Bug fix: logGroupName is now not a required field in GetLogEvents, FilterLogEvents, GetLogGroupFields, and DescribeLogStreams APIs as logGroupIdentifier can be provided instead

## 1.5.0

### Added

- AWS api-change: Added filter on `logGroupIdentifier` in  `createLogGroup`, `DescribeLogStreams` and `FilterLogEvents`

## 1.4.0

### Added

- AWS api-change: Added `fips-us-gov-east-1` and `fips-us-gov-west-1` regions
- AWS enhancement: Documentation updates.

## 1.3.0

### Added

- AWS api-change: Added `us-iso-west-1` region
- AWS api-change: Use specific configuration for `us` regions
- Added operation `filterLogEvents`

## 1.2.0

### Added

- AWS api-change: Update documentation
- Added operation `createLogGroup`

### Fixed

- Assert the provided Input can be json-encoded.

## 1.1.0

### Added

- Changed case of object's properties to camelCase.
- Added documentation in class headers.
- Added domain exceptions.

## 1.0.2

### Fixed

- If provided an unrecognized region, then fallback to default region config

## 1.0.1

### Fixed

- Make sure we throw exception from async-aws/core

## 1.0.0

### Added

- Support for PHP 8

## 0.2.0

### Removed

- Removes methods `getServiceCode`, `getSignatureVersion` and `getSignatureScopeName` from Client.

### Fixed

- Add return typehint for `describeLogStreams`

## 0.1.0

First version
