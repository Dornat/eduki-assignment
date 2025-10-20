# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [6.2.0] - ?
### Added
- Added Period to DateInterval converting ([#137](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/137))
- Added HTMLStrippedString ([#186](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/186))
- Added Currency scalar type ([#223](https://gitlab.ci.lehrermarktplatz.de/lmp/types/-/merge_requests/223))
### Fixed
- Fixed extensive memory consumption ([#156](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/156))
- Fixed DecoratedExtendedType::$instances not being compatible with DecoratedType::$instances ([#173](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/173))
- Changed return type hints to :static instead of :TypeInterface ([#181](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/181))
### Changed
- z-engine and ffi extension are not required anymore ([#156](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/156))

## [6.1.1] - ?
### Fixed
- Fixed concatenating instances of BaseString with Stringable types ([#134](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/134))
- Fixed email validation ([#141](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/141))
- Fixed enum cache collision ([#143](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/143))

## [6.1.0] - 2021-11-08
### Added
- Added: New "IP" type [#1](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/1)
- Added Composer/ClassLoader class
- Added: New "World" type ([#122](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/122))
- Added: New "BaseFloat" type ([#121](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/121))
- Added new "Period" type ([#126](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/126))
- Report the type of invalid value in TypeError thrown in custom types constructor ([#132](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/132))

## [6.0.6] - 2021-11-08
### Fixed
- Added support for casting values to mixed ([#109](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/109))
- Fixed casting support ([#110](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/110), [#111](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/111))

## [6.0.5] - 2021-03-22
### Fixed
- Fixed compatibility with PHP 8.0.* ([#91](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/91))

## [6.0.4] - 2021-03-04
No changes

## [6.0.3] - 2021-02-06
### Fixed
- Fixed PHP8 compatibility in ::from and ::fromString methods signatures ([#38](https://gitlab.ci.lehrermarktplatz.de/lmp/lmp/-/merge_requests/38))

## [6.0.2] - 2020-09-13
### Fixed
- Always create only one instance of Enum ([#4](https://gitlab.ci.lehrermarktplatz.de/lmp/types/-/merge_requests/4), [#5](https://gitlab.ci.lehrermarktplatz.de/lmp/types/-/merge_requests/5))
- Make Natural extend PositiveInteger ([#310bb972](https://gitlab.ci.lehrermarktplatz.de/lmp/types/-/commit/310bb9728ba356844f7f12c7cf83ef1cbb0b9b2c))
- Return PositiveInteger in case arithmetic operations yields a result >= 0 ([#56114e85](https://gitlab.ci.lehrermarktplatz.de/lmp/types/-/commit/56114e85281aca332c6d7e0931084f5d0ee8561a))
- Accept custom types as constructor arguments ([#96b90ce1](https://gitlab.ci.lehrermarktplatz.de/lmp/types/-/commit/96b90ce13175da286ea56477ebe700832d1437e8))
- Added support for concat to integer ([#8b30684b](https://gitlab.ci.lehrermarktplatz.de/lmp/types/-/commit/8b30684b4321e770544d7c5f96944397ea55d84b))
- Return Integer or float in case an arithmetic operation yields an invalid value ([#56358664](https://gitlab.ci.lehrermarktplatz.de/lmp/types/-/commit/5635866496280e250fb7af65e430e324667fe0ba))
- Removed custom constructor from Integer ([#3eff1cbf](https://gitlab.ci.lehrermarktplatz.de/lmp/types/-/commit/3eff1cbf192dfaddb9ad239c4c4fa769a65b637b))

6.0.1
-----

 * Bugfix: Excluded tests from classmap
 * Bugfix: Fixed integer values usage in php constructs and built-in functions
 * Bugfix: Fixed integer-to-string comparison
 * Bugfix: Fixed casting custom types to boolean
 * Bugfix: Added missing Integer::__toString method
 * Bugfix: Fixed increment/decrement for classes extending Integer

6.0.0
-----

 * BC Break: Added Core::register method, extensions are registered via autoloader hook from now on
 * Changed Core class namespace
 * Fixed support for custom type classes extending the ones from this library

5.5.4
-----

 * Load headers from memory

5.5.3
-----

 * Support latest version of lisachenko/z-engine and fixed an error on headers file import

5.5.2
-----

 * Require lisachenko/z-engine up to 0.7 version

5.5.1
-----

 * Added register_types_handlers function

5.5.0
-----

 * Added basic support for math operators and type casting

5.4.0
-----

 * Added DecoratedType::getDecorated()

5.3.0
-----

 * Added NaturalEnum

5.2.2
-----

 * Fixed numeric strings validation in IntegerEnum

5.2.1
-----

 * IntegerEnum and StringEnum are now abstract

5.2.0
-----

 * Deprecated Id in favor of Natural type

5.1.0
-----

 * Added Enum::getValidValues()

5.0.0
-----

 * Synchronizing major versions of lmp components

0.4.1
-----

 * Fixed non-int values validation in Int type

0.4.0
-----

 * Added GenericTypeTrait

0.3.0
-----

 * Added Id and Email types

0.2.0
-----

 * Added support for Type::CONSTANT() static methods
 * Added proper json serialization support

0.1.0
-----

 * Added fromString and equals methods to type interface

0.0.1
-----

 * Initial release
