# Change Log

## NOT RELEASED

### Added

- AWS api-change: Amazon Bedrock Runtime adds an optional `projectIdentifier` parameter to `InvokeModel`, allowing requests to specify a project by ID or ARN.
- Support FIPS endpoints in all regions, with `fips-<region>` or `<region>-fips`.

### Dependency bumped

- Require `async-aws/core` 1.31 or later.

### Fixed

- Fix endpoint of the Chinese, isolated and sovereign regions which were not listed in the client.

## 1.3.0

### Added

- AWS api-change: Supporting Request Metadata for Invoke Model and Invoke Model with Response Stream

## 1.2.0

### Added

- Add `UNKNOWN_TO_SDK` value to enums that is used when the API returns an value that is not (or not yet) known by the AsyncAws
- AWS api-change: Amazon Bedrock Runtime Service Tier Support Launch
- AWS api-change: Bedrock Runtime Reserved Service Support

### Dependency bumped

- Drop support for PHP versions lower than 8.2

### Changed

- Apply new CodingStandard from latest php-cs-fixer.

## 1.1.1

### Changed

- AWS enhancement: Documentation updates.

## 1.1.0

### Added

- AWS api-change: New options for how to handle harmful content detected by Amazon Bedrock Guardrails.
- AWS api-change: This release introduces our latest bedrock runtime API, InvokeModelWithBidirectionalStream. The API supports both input and output streams and is supported by only HTTP2.0.

### Changed

- Sort exception alphabetically.

## 1.0.0

First version
