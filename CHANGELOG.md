<!--suppress MarkdownUnresolvedLinkLabel -->
# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

- `Added` for new features.
- `Changed` for changes in existing functionality.
- `Deprecated` for soon-to-be removed features.
- `Removed` for now removed features.
- `Fixed` for any bug fixes.
- `Security` in case of vulnerabilities

## [4.0.0] - Upcoming

### Added

- Added new methods:
  - `setTrustedProxies`
  - `getAllowedHosts`
  - `setAllowedHosts`
  - `getJson`
  - `setIpHeaders`
  - `isLocalhost`
  - `setIgnorePrivateIps`
- Header fallback built from `$_SERVER` when `getallheaders()` is unavailable

### Changed

- Updated minimum PHP version to 8.4
- `getIp` and `isHttps` no longer trust forwarded headers unless `REMOTE_ADDR` is a trusted proxy
- `isHttps` no longer assumes port 443 is HTTPS
- `getIp` returns a normalized address (no port, IPv4-mapped IPv6 converted) and no longer returns `localhost` for `::1`; use `isLocalhost`
- `getIp` only reads `X-Forwarded-For` by default (no longer `Client-IP`, `X-Cluster-Client-IP` or `Forwarded-For`); use `setIpHeaders` to change
- `getHost` honors `X-Forwarded-Host` from trusted proxies
- `getIp` evaluates at most the last 10 forwarded addresses
- `isCli` relies on `php_sapi_name()` only
- `getRequest` uses the original `QUERY_STRING`
- Header names are case-insensitive, and headers and body are cached
- `has*` methods now report falsy values such as `"0"` as present
- `isJson` and `wantsJson` no longer throw a `TypeError` when headers are missing
- `getBody` no longer throws when the stream cannot be read
- All `has*()` methods now check for non-null rather than truthiness
  A value of `0` or `false` will now return `true` for `has*()` methods, as these are valid values
- Header lookups are now case-insensitive
- Headers are now read once and cached in a static variable to improve performance
- Methods `isJson()` and `wantsJson()` now cast the header to a string, so they no longer throw a `TypeError`
  when the header is missing
- Method `getBody()` now reads `php://input` once, caches it, and returns `''` on failure
- Method `getRequest()` query string now comes from `QUERY_STRING` server variable, rather than `REQUEST_URI`, 
  so it isn't re-encoded or reordered
- Method `isCli()` now relies only on `php_sapi_name()`
- Method `getIp()` now reads `$_SERVER` keys directly instead of copying the entire array
- Method `getType()` now uses a `match`, replacing the redundant `isset` checks

## [3.1.2] - 2024.12.25

### Fixed

- Fixed `null` type error in `getMethod`.

## [3.1.1] - 2024.12.23

### Added

- Tested up to PHP v8.4.
- Updated GitHub issue templates

## [3.1.0] - 2024.09.09

### Added

- Added `PART_*` constants to be used in the `getRequest` method.

### Removed

- Removed dependency for `php-validator` library.

## [3.0.1] - 2023.05.14

### Changed

- Updated vendor libraries.

## [3.0.0] - 2023.01.26

### Added

- Added support for PHP 8.

## [2.1.0] - 2021.09.14

### Added

- Added support for `$_FILES` global with the `getFile` and `hasFile` methods.

### Changed

- Updated vendor libraries.

## [2.0.1] - 2021.02.15

### Changed

- Updated vendor libraries.

### Fixed

- Fixed bug in `isHttps` method not detecting https behind a load balancer.

## [2.0.0] - 2020.11.06

### Changed

- Renamed methods `getContent` and `hasContent` to `getBody` and `hasBody` respectively, as this more accurately depicts the HTTP request element.

## [1.3.0] - 2020.09.14

### Added

- Added `isCli` method.

## [1.2.0] - 2020.09.04

### Added

- Added support for `CONNECT`, `OPTIONS` and `TRACE` request methods.

## [1.1.0] - 2020.09.02

### Added

- Added `isJson` and `wantsJson` methods.

## [1.0.1] - 2020.08.29

### Changed

- Replaced using `$_SERVER['SERVER_NAME']` with `$_SERVER['HTTP_HOST']` in `getRequest()`, as this is more accurately associated with the incoming HTTP request.

## [1.0.0] - 2020.07.27

### Added

- Initial release.