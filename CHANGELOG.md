# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [v6.3.0] - 2026-12-02

### Changed

- Raised the minimum `aws/aws-sdk-php` version to 3.408.1, which fixes the web identity (IRSA) STS client leak
  ([aws/aws-sdk-php#3425](https://github.com/aws/aws-sdk-php/pull/3425)), and removed this package's v6.1.0 workaround.
  STS calls now use the SDK's default client settings instead of 5 second timeouts.
- SQS queue connections no longer default to this package's cached credentials. To keep caching them, set
  `queue.connections.sqs.credential_cache` to `['enabled' => true, 'store' => '<store>']`.

## [v6.2.0] - 2026-11-20

### Added

- SQS queue connections build their `SqsClient` through a container-bound factory (`SqsConnector::CLIENT_FACTORY`),
  so tests can bind a mock client again.

## [v6.1.0] - 2026-11-20

### Changed

- Raised the minimum `aws/aws-sdk-php` version to 3.358.

### Fixed

- Web identity (IRSA) credentials now reuse one STS client. The SDK built a new one on every refresh, leaking about
  1 MB of native memory per refresh in long-running processes such as queue workers. The client uses the same 5 second
  timeouts and `standard` retry mode as the other clients.
- SQS queue connections without `credentials` or a `key` and `secret` now use this package's cached credentials, so
  queue workers also share the STS client. Laravel's `credential_cache` option is no longer needed for them.

## [v6.0.0] - 2026-10-19

### Changed

- AWS clients now use the `standard` retry mode.
- Credentials are now cached using Laravel's `Illuminate\Queue\AwsCredentialCache`.
- Replaced `illuminate/*` requirements with `laravel/framework` `^13.27`.

### Removed

- Removed the custom SQS queue connector. To keep caching SQS credentials, set
  `queue.connections.sqs.credential_cache` to `['enabled' => true, 'store' => '<store>']`.
  Laravel's SQS connector defaults both timeouts to 60 seconds; set `queue.connections.sqs.http.connect_timeout` and
  `queue.connections.sqs.http.timeout` to change them.
- Removed `EasyAws\Cache\Adapter`.

## [v5.1.0] - 2026-09-11

### Added

- Added support for PHP 8.5.

## [v5.0.0] - 2026-08-27

### Added

- Added support for Laravel 13.
- Added support for PHP 8.4.

### Removed

- Removed support for Laravel 12.
- Removed support for PHP 8.2.

## [v4.0.1] - 2026-04-02

### Fixed

- Restored SQS client `timeout` to `60.0` seconds. Setting it to `5.0` in v3.0.4 broke SQS long-polling, which waits up to 20 seconds for messages.

## [v4.0.0] - 2026-03-17

### Added

- Added support for Laravel 12.

### Removed

- Removed support for Laravel 10.
- Removed support for Laravel 11.
- Removed support for PHP 8.1.

## [v3.0.5] - 2025-11-17

### Added

- Added support for the Athena client

## [v3.0.4] - 2025-02-14

### Added

- Set `timeout` to `5.0` for the following AWS services:
  - DynamoDB
  - Lambda
  - S3
  - SNS
  - SQS

## [v3.0.3] - 2025-02-13

### Changed

- Set `connect_timeout` to `5.0` for the following AWS services:
  - DynamoDB 
  - Lambda
  - S3
  - SNS

### Removed

- Removed `timeout` from SQS client, so it returns to the default behaviour of waiting indefinitely.

## [v3.0.2] - 2025-01-10

### Changed

- Decreased SQS client `connect_timeout` from 60 to 5.

## [v3.0.1] - 2024-08-29

### Added

- Added support for Laravel 11.

## [v3.0.0] - 2023-09-07

### Added

- Added CircleCI pipeline to run tests.
- Added PHP-CS-Fixer as code style linter for project.
- Added support for Laravel 10.

### Removed

- Removed PHP_CodeSniffer as code style linter for project.
- Removed support for Laravel 5.
- Removed support for Laravel 6.
- Removed support for Laravel 7.
- Removed support for Laravel 8.
- Removed support for Laravel 9.

## [v2.1.1] - 2023-06-19

### Fixed

- The configuration for the Laravel AWS SDK service provider is now passed to the AWS SDK credential provider. This
  fixes the issue of the STS client always using the `us-east-1` regional endpoint.

[v6.3.0]: https://github.com/HealthengineAU/laravel-easy-aws/compare/v6.2.0...v6.3.0
[v6.2.0]: https://github.com/HealthengineAU/laravel-easy-aws/compare/v6.1.0...v6.2.0
[v6.1.0]: https://github.com/HealthengineAU/laravel-easy-aws/compare/v6.0.0...v6.1.0
[v6.0.0]: https://github.com/HealthengineAU/laravel-easy-aws/compare/v5.1.0...v6.0.0
[v5.1.0]: https://github.com/HealthengineAU/laravel-easy-aws/compare/v5.0.0...v5.1.0
[v5.0.0]: https://github.com/HealthengineAU/laravel-easy-aws/compare/v4.0.1...v5.0.0
[v4.0.1]: https://github.com/HealthengineAU/laravel-easy-aws/compare/v4.0.0...v4.0.1
[v4.0.0]: https://github.com/HealthengineAU/laravel-easy-aws/compare/v3.0.5...v4.0.0
[v3.0.5]: https://github.com/HealthengineAU/laravel-easy-aws/compare/v3.0.4...v3.0.5
[v3.0.4]: https://github.com/HealthengineAU/laravel-easy-aws/compare/v3.0.3...v3.0.4
[v3.0.3]: https://github.com/HealthengineAU/laravel-easy-aws/compare/v3.0.2...v3.0.3
[v3.0.2]: https://github.com/HealthengineAU/laravel-easy-aws/compare/v3.0.1...v3.0.2
[v3.0.1]: https://github.com/HealthengineAU/laravel-easy-aws/compare/v3.0.0...v3.0.1
[v3.0.0]: https://github.com/HealthengineAU/laravel-easy-aws/compare/v2.1.2...v3.0.0
[v2.1.1]: https://github.com/HealthengineAU/laravel-easy-aws/compare/v2.1.0...v2.1.1
