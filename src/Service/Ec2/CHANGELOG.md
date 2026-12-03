# Change Log

## NOT RELEASED

### Added

- AWS api-change: EC2 AMIs can now show vulnerability data and be targeted directly for scanning.
- AWS api-change: Amazon EBS now supports multi-AZ volumes that synchronously replicate writes across two AZs, with RPO 0 and sub-10-second failover. New Adaptive Volumes (gp3a, io2a) charge only for data stored, not provisioned size, so you can size for growth. Adds TRIM support for all volume types.
- AWS api-change: This release adds APIs to support Virtual Edge Network and Transit Gateway SSE connect attachment integration
- AWS api-change: This release adds documentation for the T9g instance family to the EC2 ModifyDefaultCreditSpecification and GetDefaultCreditSpecification APIs, adds the disable-complete state for IPAM routing policy registrations, and adds Network Firewall automated Internet firewall API changes.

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
