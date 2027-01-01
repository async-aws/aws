# Change Log

## NOT RELEASED

### Added

- Support FIPS endpoints in all regions, with `fips-<region>` or `<region>-fips`.

### Dependency bumped

- Require `async-aws/core` 1.31 or later.

### Changed

- Drop support for the pseudo region `ingest-fips-*`, use `fips-*` instead.

### Fixed

- Fix endpoint of the Chinese, isolated and sovereign regions which were not listed in the client.

## 2.1.1

### Changed

- Remove redundant ext-json requirement

## 2.1.0

### Added

- Add `UNKNOWN_TO_SDK` value to enums that is used when the API returns an value that is not (or not yet) known by the AsyncAws

### Dependency bumped

- Drop support for PHP versions lower than 8.2

### Changed

- Apply new CodingStandard from latest php-cs-fixer.
- Remove unnecessary `use` statements

## 2.0.5

### Changed

- Sort exception alphabetically.

## 2.0.4

### Changed

- Enable compiler optimization for the `sprintf` function.

## 2.0.3

### Changed

- Add `Accept: application/json` header in request to fix incompatibility with 3rd party providers

## 2.0.2

### Changed

- AWS enhancement: Documentation updates.

## 2.0.1

### Changed

- Allow passing explicit null values for optional fields of input objects

## 2.0.0

### BC-BREAK

- The return type for `\AsyncAws\TimestreamWrite\ValueObject\Record::getVersion` uses `int` instead of `string` to reflect the AWS type.
- The return type for `\AsyncAws\TimestreamWrite\ValueObject\RejectedRecord::getExistingVersion` uses `int` instead of `string` to reflect the AWS type.

### Added

- Avoid overriding the exception message with the raw message
- Use int as the PHP representation of long fields in generated code

### Changed

- Improve parameter type and return type in phpdoc

## 1.1.0

### Added

- AWS api-change: Added `us-gov-west-1-fips` region
- AWS enhancement: Documentation updates.

## 1.0.0

### Added

- AWS api-change: Added `ingest-fips-us-` and `ingest-us-` regions.

### Fixed

- Fixed crashes when details in error responses are missing.

## 0.1.1

### Added

- Added support for endpoint discovery

## 0.1.0

First version
