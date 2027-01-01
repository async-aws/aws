# Change Log

## NOT RELEASED

### Added

- AWS api-change: EC2 AMIs can now show vulnerability data and be targeted directly for scanning.
- AWS api-change: Amazon EBS now supports multi-AZ volumes that synchronously replicate writes across two AZs, with RPO 0 and sub-10-second failover. New Adaptive Volumes (gp3a, io2a) charge only for data stored, not provisioned size, so you can size for growth.
- AWS api-change: Adds support for applying your organization path as a stamp on your EC2 images (AMIs) and configuring organization paths as ImageProviders in Allowed AMIs
- AWS api-change: Adding new reserved volume parameters
- Support FIPS endpoints in all regions, with `fips-<region>` or `<region>-fips`.

### Dependency bumped

- Require `async-aws/core` 1.31 or later.

## 1.3.0

### Added

- AWS api-change: EC2 allows AMI owners to define compatible instance types on their AMIs, blocking RunInstances calls automatically for launches on non-permitted instance types.

## 1.2.0

### Added

- AWS api-change: This launch surfaces the public SSM parameter associated with public AMIs in the AMI metadata.

## 1.1.0

### Added

- AWS api-change: This release adds support for AMI Watermark which a structured identifier that helps in tracking AMI provenance

## 1.0.0

First version
