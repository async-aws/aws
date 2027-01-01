# Change Log

## NOT RELEASED

### Added

- Support FIPS endpoints in all regions, with `fips-<region>` or `<region>-fips`.

### Dependency bumped

- Require `async-aws/core` 1.31 or later.

### Fixed

- Fix signature in FIPS regions.
- Fix endpoint of the Chinese, isolated and sovereign regions which were not listed in the client.

## 1.2.0

### Dependency bumped

- Drop support for PHP versions lower than 8.2

### Changed

- Apply new CodingStandard from latest php-cs-fixer.

## 1.1.4

### Changed

- Sort exception alphabetically.

## 1.1.3

### Changed

- Enable compiler optimization for the `sprintf` function.

## 1.1.2

### Changed

- Add `Accept: application/json` header in request to fix incompatibility with 3rd party providers

## 1.1.1

### Changed

- Allow passing explicit null values for optional fields of input objects

## 1.1.0

### Added

- Avoid overriding the exception message with the raw message

### Changed

- Improve parameter type and return type in phpdoc

## 1.0.0

### Added

- AWS api-change: changed `cn-north-1` région endpoint

## 0.1.0

First version
