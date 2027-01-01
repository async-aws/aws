# Change Log

## NOT RELEASED

### Added

- Support FIPS endpoints in all regions, with `fips-<region>` or `<region>-fips`.

### Dependency bumped

- Require `async-aws/core` 1.31 or later.

### Changed

- AWS enhancement: Documentation updates.

## 1.4.1

### Changed

- Remove redundant ext-json requirement

## 1.4.0

### Added

- Add `UNKNOWN_TO_SDK` value to enums that is used when the API returns an value that is not (or not yet) known by the AsyncAws
- AWS api-change: Added `us-isob-west-1` region
- AWS api-change: Added `eusc-de-east-1` region
- AWS api-change: This release switch to the AWS JSON 1.1 Procol, replacing the currently utilized one, AWSQuery.

### Dependency bumped

- Drop support for PHP versions lower than 8.2

### Changed

- Apply new CodingStandard from latest php-cs-fixer.
- Use a more stable sorting for the list of generated region metadata
- Remove unnecessary `use` statements

## 1.3.1

### Changed

- AWS enhancement: Documentation updates.

## 1.3.0

### Added

- AWS api-change: Added `eu-isoe-west-1` region

### Changed

- Normalize the composer requirements
- Sort exception alphabetically.

## 1.2.0

### Added

- AWS api-change: Added `us-isof-east-1` and `us-isof-south-1` regions

## 1.1.1

### Changed

- AWS enhancement: Documentation updates.

## 1.1.0

### Added

- AWS api-change: Adds support for adding related Entity information to metrics ingested through PutMetricData.

### Changed

- use strict comparison `null !==` instead of `!`

## 1.0.3

### Changed

- Enable compiler optimization for the `sprintf` function.

## 1.0.2

### Changed

- AWS enhancement: Documentation updates.

## 1.0.1

### Changed

- Allow passing explicit null values for optional fields of input objects

## 1.0.0

### Added

- AWS enhancement: Documentation updates.
- Avoid overriding the exception message with the raw message
- Use int as the PHP representation of long fields in generated code

### Changed

- Improve parameter type and return type in phpdoc

## 0.2.0

### Added

- AWS enhancement: Documentation updates.
- AWS api-change: Added FORBIDDEN status code
- AWS api-change: Added includeLinkedAccounts and owningAccount in ListMetrics
- BC BREAK: ListMetricsOutput now yields over `metrics` AND `owningAccounts`

## 0.1.1

### Added

- AWS api-change: Added `us-iso-west-1` region
- AWS api-change: Use specific configuration for `us` regions

## 0.1.0

First version
