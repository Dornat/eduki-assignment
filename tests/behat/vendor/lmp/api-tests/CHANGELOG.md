# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [6.2.0] - ?
### Removed
- Removed `phpunit/phpunit` from dependencies ([#195](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/195))

## [6.1.0] - 2021-11-08
### Added
- Added "I wait for seconds" step definition ([#53](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/53)
- Added "I send graphql query to" step definition ([#55](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/55)
### Changed
- Removed overlap with `IntegrationApiTrait::iHaveAWithTheFollowingData()`
- Replace placeholders in endpoints ([#54](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/54)

## [6.0.6] - 2021-11-08
### Fixed
- Fixed missing "json" field error in GET requests ([#112](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/112))

## [6.0.5] - 2021-03-22
### Fixed
- Added PHP8 to supported versions in composer.json ([#94](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/94))

## [6.0.4] - 2021-03-04
No changes

## [6.0.3] - 2021-02-06
No changes

## [6.0.2] - 2020-09-13
### Fixed
- Override registerHttpClient from IntegrationApiTrait in order to support BC compatibility ([#20](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/20))

6.0.1
-----

 * Replace placeholders in request body [#11](https://gitlab.ci.lehrermarktplatz.de/lmp/api-tests/-/merge_requests/11)

6.0.0
-----

 * Require lmp/integration-tests 6+
 * Removed json-rpc test context

5.1.0
-----

 * Always send requests via http client

5.0.6
-----

 * Fixed compatibility with latest lmp/types

5.0.5
-----

 * Fixed compatibility with latest lmp/micro

5.0.4
-----

 * Fixed suite hook access modifier

5.0.3
-----

 * Register lmp types handlers before running tests

5.0.2
-----

 * Removed tonicforhealth/behat-parallel-scenario

5.0.1
-----

 * Don't require jsonrpc server

5.0.0
-----

 * Removed common testing functionality

0.6.0 
-----

 * Updated `lmp/micro`

0.5.0
-----

 * Added `@AfterBootApp` annotation handler

0.4.2
-----

 * Wait for external services

0.4.1
-----

 * Parse arrays in payload before sending requests to exteernal services

0.4.0
-----

 * Replace placeholders in headers
 * Added ability to specify arrays in payloads
 * Added static $app property to RestApiContext

0.3.1
-----

 * Run pre-start and pre-run events before running tests

0.3.0
-----

 * Added "the property is a JSON array of length" step definition
 * Added "the property contains JSON array" step definition
 * Added "the property should be empty" step definition

0.2.0
-----

 * Added "response content should be equal to" step definition

0.1.4
-----

 * Fixed `payloadContains` method to handle nested elements

0.1.3
-----

 * Preserve response content and parsed payload between assertions

0.1.2
-----

 * Don't initialize application more than once

0.1.1
-----

 * Don't initialize application more than once

0.1.0
-----

 * Added parallel executor

0.0.2
-----

 * Fixed namespaces

0.0.1
-----

 * Initial release
