# Change Log

## NOT RELEASED

### Added

- Support FIPS endpoints in all regions, with `fips-<region>` or `<region>-fips`.

### Dependency bumped

- Require `async-aws/core` 1.31 or later.

### Fixed

- Fix endpoint of the Chinese, isolated and sovereign regions which were not listed in the client.

## 1.2.0

### Added

- AWS api-change: Launching Bedrock Managed Knowledge Bases. Added support for resource-based policies on Knowledge Base resources, enabling cross-account access for Managed Knowledge Bases.

## 1.1.1

### Changed

- Remove redundant ext-json requirement

## 1.1.0

### Added

- Add `UNKNOWN_TO_SDK` value to enums that is used when the API returns an value that is not (or not yet) known by the AsyncAws

### Changed

- AWS enhancement: Documentation updates.

## 1.0.0

First version
