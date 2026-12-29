# Change Log

## [2.2.3] - 2026-12-29

+ **Security**:
    + Require Livewire 4.4.14 or newer in the 4.x series and update the package and example lockfiles to address [GHSA-cj62-77f8-5j8p](https://github.com/livewire/livewire/security/advisories/GHSA-cj62-77f8-5j8p).
    + Refresh affected transitive dependencies in both lockfiles (HTML5, Nette utilities and generator, CommonMark, and email validation).

## [2.2.2] - 2026-12-28

+ **Security**:
    + Require Livewire 4.4.13 or newer within major 4; refresh both development and example lockfiles to audited dependencies, including Carbon 3.17.0, Filament 5.12.7, and patched Symfony, Guzzle and OpenSpout.
    + Decline asynchronous cell resolution if Filament's table-filter scope cannot be applied; bound and validate browser-supplied cell tokens.
    + Do not send private, reserved or multicast addresses to the default lookup service; bound connection time, total time and response size, verify TLS and do not follow redirects.
    + Update the example app to PHP 8.3 for patched OpenSpout compatibility. The distributed package retains PHP 8.2 compatibility; consumers should audit their own dependency graph. The currently patched OpenSpout 4.33.1 requires PHP 8.3 or newer.


## [2.2.1] - 2026-11-30

+ **Changes**:
    + Refresh the package and example lockfiles to Filament 5.12.2, Livewire 4.4.10, Laravel 12.74.0, and patched Symfony dependencies
    + Resolve package development dependencies for PHP 8.3 and example dependencies for PHP 8.2
    + Update the CI PHP setup action and exclude the example app and test configuration from distribution archives

## [2.2.0] - 2026-09-16

+ **Changes**:
    + Resolve IP locations asynchronously so the table render is never blocked by the location API
    + Resolve each cell in its own request so values appear one by one as they load
    + Add `loadingState()`, `errorState()`, `errorStateUsing()`, `whenVisible()`, and `retryable()` options
    + Remove location response caching; use `locationResolver()` for caching, a proxy, or a self-hosted service
    + Register the column's JavaScript and CSS through Filament's asset pipeline

## [2.1.0] - 2026-08-17

+ **Changes**:
    + Add lazy loading for IP location lookups
    + Cache default location provider responses for 24 hours
    + Update documentation and tests for lazy loading

## [2.0.0] - 2026-08-16

+ **Changes**:
    + Upgrade support to Filament v5
    + Require PHP 8.2 or newer
    + Add a custom location resolver for caching or alternative IP location providers
    + Add feature tests and Composer test script
    + Add continuous integration for PHP 8.3, 8.4, and 8.5
    + Add an example Laravel 12 and Filament 5 application
    + Add security policy and Dependabot configuration
    + Fix stale location data when reusing the column for different records

## [1.0.2] - 2023-08-13

+ **Changes**:
    + update License and Changelog paths in README.md

## [1.0.1] - 2023-08-08

+ **Changes**:
    + update screenshot path in README.md

## [1.0.0] - 2023-07-05

+ **Changes**:
    + Support Filament v3

## [0.2.0] - 2023-06-30

+ **Changes**:
    + Add customization option to the column

## [0.1.0] - 2023-06-26

+ **Changes**:
    + Setup package
    + Release beta version
