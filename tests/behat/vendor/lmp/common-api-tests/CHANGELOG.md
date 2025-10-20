# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [6.2.0] - ?
### Fixed
- Sort response payload to consistently display constraint diff ([#185](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/185))
- Replace placeholders in nested json properties ([#211](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/211))
### Changed
- Updated dependencies ([#195](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/195))

## [6.1.1] - ?
### Fixed
- Fixed false positives in ArrayElementsSubset constraint ([#147](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/147))

## [6.1.0] - 2021-11-08
### Fixed
- Placeholder fix for "not string" values ([#123](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/123))
- Placeholder fix for "quoted" strings ([#87](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/87))
- Moved `I save x to "y" placeholder` step definition from `PlaceholderTrait` to `ResponseTrait` ([#116](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/116))
- Fixed boolean comparing in `the "x" property should be equal to "y"` step ([#117](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/117))
### Added
- `PlaceholderContext` class — a shared placeholders' collection, to work between multiple feature contexts
- Added `I save x to "y" placeholder` step definition ([#56](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/56)

## [6.0.6] - 2021-11-08
### Fixed
- Always cast placeholder value to string

## [6.0.5] - 2021-03-04
### Fixed
- Placeholder fix for "quoted" strings ([#88](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/88))
- Added PHP8 to supported versions in composer.json ([#94](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/94))

## [6.0.4] - 2021-03-04
No changes

## [6.0.3] - 2021-02-06
### Fixed
- Always traverse the entire tree in ArrayElementsSubset constraint ([#51](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/51))
- Don't compare empty nested arrays in ArrayElementsSubset ([#57](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/57))

## [6.0.2] - 2020-09-13
### Fixed
- Removed check on $returnResult while evaluating ([#5](https://gitlab.ci.lehrermarktplatz.de/lmp/common-api-tests/-/merge_requests/5))

6.0.0
-----

 * BC Break: Removed support for Field, Type and Value columns in payload
 * Disabled behat cache
 * Removed Dockerfile-test

5.0.0
-----

 * Added `PlaceholderTrait`
 * Added `ResponseTrait`

0.0.1
-----

 * Initial release
