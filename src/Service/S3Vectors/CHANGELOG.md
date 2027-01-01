# Change Log

## NOT RELEASED

### Added

- AWS api-change: Amazon S3 Vectors now supports metadata prefiltering, providing higher recall on filtered queries.
- AWS api-change: Amazon S3 Vectors now supports hybrid search, providing metadata text search along with vector search.

### Changed

- Throw `UnparsableResponse` instead of a `TypeError` when a required timestamp cannot be parsed
- AWS enhancement: Documentation updates.

### Fixed

- Fix endpoint, which uses the domain `api.aws`.

## 2.1.0

### Added

- AWS api-change: Amazon S3 Vectors now supports paginated QueryVectors requests, returning up to 10,000 results per query.

## 2.0.2

### Fixed

- Fix QueryVectors's filter option silently ignored

## 2.0.1

### Changed

- Remove redundant ext-json requirement

## 2.0.0

### BC-BREAK

- Generic `VectorData` value object now have strict types for all its getters and setters. This may lead to type errors in existing code if you were passing or expecting different types.

### Added

- Add `UNKNOWN_TO_SDK` value to enums that is used when the API returns an value that is not (or not yet) known by the AsyncAws

## 1.0.0

First version
