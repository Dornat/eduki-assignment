# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [6.2.0] - ?
### Added
- Added FileBufferStream class ([#155](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/155))
- Added timeout, read_timeout and connect_timeout settings ([#188](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/188))

## [6.1.1] - 2022-06-04
### Fixed
- Fixed off-by-one error in DefaultRetryDecider ([#162](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/162))

## [6.1.0] - 2021-11-08
### Added
- `X-Log-Level-*` headers proxying (from the current request context) ([#81](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/81))
- Debug logs when retrying requests ([#85](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/85))

## [6.0.6] - 2021-11-08
### Fixed
- Reset curl handles before server start ([#115](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/115))

## [6.0.5] - 2021-03-22
### Fixed
- Added PHP8 to supported versions in composer.json ([#94](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/94))

### Changed
- Order of checks in the retry decider, to speedup common workflows ([#90](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/90))

## [6.0.4] - 2021-03-04
No changes

## [6.0.3] - 2021-02-06
### Fixed
- Fixed factory methods singatures in middlewares ([#35](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/35))

## [6.0.2] - 2020-09-13
### Fixed
- Require Guzzle from the upstream, 7.0 has been released there ([#2](https://gitlab.ci.lehrermarktplatz.de/lmp/http-client/-/merge_requests/2))
- Always retry "Connection reset by peer" errors ([#9](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/9))
- Disabled DNS cache ([#10](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/10))

6.0.1
-----

 * Bugfix: Excluded tests from classmap

6.0.0
-----

 * BC Break: Require Guzzle 7+
 * BC Break: Increased default retry attempts number and interval

5.0.2
-----

 * Added ability to disable tracing
 * Minor performance fixes

5.0.1
-----

 * Don't require lmp/option

5.0.0
-----

 * Synchronizing major versions of lmp components

0.1.0
-----

 * Added HTTPMethod constants

0.0.6
-----

 * Added ability to configure retry attempts and interval

0.0.5
-----

 * Don't expect every request to have authorization headers

0.0.4
-----

 * Fixed compatibility with latest micro-http

0.0.3
-----

 * Fixed invalid request context usage in credentials and UID middlewares

0.0.2
-----

 * Fixed inflector config

0.0.1
-----

 * Initial release
