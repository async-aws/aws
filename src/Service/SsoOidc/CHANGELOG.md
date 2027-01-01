# Change Log

## NOT RELEASED

### Added

- Support FIPS endpoints in all regions, with `fips-<region>` or `<region>-fips`.

### Dependency bumped

- Require `async-aws/core` 1.31 or later.

### Fixed

- Fix endpoint of the Chinese, isolated and sovereign regions which were not listed in the client.

## 1.4.0

### Added

- Added operations `RegisterClient` and `StartDeviceAuthorization`.

## 1.3.0

### Added

- AWS api-change: Added `eusc-de-east-1` region

## 1.2.1

### Changed

- Remove redundant ext-json requirement

## 1.2.0

### Added

- Add `UNKNOWN_TO_SDK` value to enums that is used when the API returns an value that is not (or not yet) known by the AsyncAws
- AWS api-change: Rework regions configuration
- AWS api-change: This release includes exception definition and documentation updates.

### Dependency bumped

- Drop support for PHP versions lower than 8.2

### Changed

- Apply new CodingStandard from latest php-cs-fixer.

## 1.1.1

### Changed

- Sort exception alphabetically.

## 1.1.0

### Added

- AWS api-change: Added `ap-southeast-5` region

## 1.0.1

### Changed

- AWS enhancement: Documentation updates.

## 1.0.0

First version
