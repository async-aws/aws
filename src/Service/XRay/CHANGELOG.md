# Change Log

## NOT RELEASED

### Added

- Support FIPS endpoints in all regions, with `fips-<region>` or `<region>-fips`.

### Dependency bumped

- Require `async-aws/core` 1.31 or later.

## 1.5.1

### Changed

- Remove redundant ext-json requirement

## 1.5.0

### Added

- AWS api-change: Added `us-isob-west-1` region
- AWS api-change: Added `eusc-de-east-1` region

### Dependency bumped

- Drop support for PHP versions lower than 8.2

### Changed

- Apply new CodingStandard from latest php-cs-fixer.
- Use a more stable sorting for the list of generated region metadata

## 1.4.0

### Added

- AWS api-change: Added `eu-isoe-west-1` region
- AWS api-change: Added `us-iso-east-1` and `us-iso-west-1` regions.

## 1.3.0

### Added

- AWS api-change: Added `us-isof-east-1`  and `us-isof-south-1` regions

## 1.2.1

### Changed

- AWS enhancement: Documentation updates.

## 1.2.0

### Added

- AWS api-change: Added `us-isob-east-1` region

### Changed

- Enable compiler optimization for the `sprintf` function.

## 1.1.1

### Changed

- Add `Accept: application/json` header in request to fix incompatibility with 3rd party providers

## 1.1.0

### Added

- Avoid overriding the exception message with the raw message

### Changed

- Improve parameter type and return type in phpdoc

## 1.0.0

### Added

- Nothing changed. Let's release a First stable version

## 0.1.1

### Added

- AWS api-change: Use specific configuration for `us` regions

## 0.1.0

First version
