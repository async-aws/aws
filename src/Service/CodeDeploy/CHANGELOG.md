# Change Log

## NOT RELEASED

### Added

- AWS api-change: AWS CodeDeploy now returns the deployment mode on GetDeployment and BatchGetDeployments. The new deploymentMode field on DeploymentInfo indicates whether a deployment used the standard deployment process or restarted the application using a previously installed revision (RESTART mode).
- AWS api-change: Adds support for suspending Amazon EC2 Auto Scaling processes during CodeDeploy EC2 in-place deployments. Use ec2DeploymentOptions to choose which processes are suspended and resumed.
- AWS api-change: Adds support for queuing CodeDeploy deployments when a deployment group already has a deployment in progress.
- Support FIPS endpoints in all regions, with `fips-<region>` or `<region>-fips`.

### Dependency bumped

- Require `async-aws/core` 1.31 or later.

## 2.5.0

### Added

- AWS api-change: Added a deploymentMode parameter to CreateDeployment. Set it to RESTART to restart an EC2 and on-premises fleet, using the last successful revision, honoring Deployment Configuration.

## 2.4.2

### Fixed

- Fix typos.

## 2.4.1

### Changed

- Remove redundant ext-json requirement

## 2.4.0

### Added

- Add `UNKNOWN_TO_SDK` value to enums that is used when the API returns an value that is not (or not yet) known by the AsyncAws
- AWS api-change: Added `us-isob-west-1` region
- AWS api-change: Added `eusc-de-east-1` region

### Dependency bumped

- Drop support for PHP versions lower than 8.2

### Changed

- Apply new CodingStandard from latest php-cs-fixer.
- Use a more stable sorting for the list of generated region metadata
- Remove unnecessary `use` statements

## 2.3.0

### Added

- AWS api-change: Added `eu-isoe-west-1` region

### Changed

- Sort exception alphabetically.

## 2.2.0

### Added

- AWS api-change: Added `us-isof-east-1` and `us-isof-south-1` regions

## 2.1.3

### Changed

- Enable compiler optimization for the `sprintf` function.

## 2.1.2

### Changed

- Add `Accept: application/json` header in request to fix incompatibility with 3rd party providers

## 2.1.1

### Changed

- AWS enhancement: Documentation updates.

## 2.1.0

### Added

- AWS api-change: Add `AUTOSCALING_TERMINATION` const to `DeploymentCreator`.

### Changed

- Allow passing explicit null values for optional fields of input objects
- AWS enhancement: Documentation updates.

## 2.0.0

### BC-BREAK

- The return type for the methods `getFailed`, `getInProgress`, `getPending`, `getReady`, `getSkipped` and `getSucceeded` of `\AsyncAws\CodeDeploy\ValueObject\DeploymentOverview` uses `int` instead of `string` to reflect the AWS type.

### Added

- Use int as the PHP representation of long fields in generated code

### Changed

- Improve parameter type and return type in phpdoc

## 1.4.0

### Added

- AWS api-change: This release allows you to override the alarm configurations when creating a deployment.

## 1.3.0

### Added

- AWS api-change: Added `us-iso-west-1` region
- AWS api-change: Use specific configuration for `us` regions
- Added `createDeployment` method
- Added `getDeployment` method

## 1.2.1

### Fixed

- AWS api-change: Improve documentation
- Assert the provided Input can be json-encoded.

## 1.2.0

### Added

- Added documentation in class headers.
- Added domain exceptions.

## 1.1.1

### Fixed

- If provided an unrecognized region, then fallback to default region config

## 1.1.0

### Added

- Added region us-isob-east-1

## 1.0.0

### Added

- Support for PHP 8

## 0.2.0

### Removed

- Removes methods `getServiceCode`, `getSignatureVersion` and `getSignatureScopeName` from Client.

## 0.1.1

### Fixed

- Use camelCase for all getter methods.

## 0.1.0

First version
