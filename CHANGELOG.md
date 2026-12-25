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

## [3.3.0] - 2026.12.25

### Added

- Added `setTrustedProxies` method.

### Security

- `getIp`, `isLocalhost` and `isHttps` trust forwarded headers from any client by default, 
  allowing the IP address and protocol (including in `getUrl` and `getRequestParts`) to be spoofed. 
  Use `setTrustedProxies` to prevent this. The default behavior is unchanged.

## [3.2.0] - 2026.12.07

### Added

- Added `isValidMethod`, `getHost`, `isLocalhost` and `getJson` methods.
- Added `getUploadedFiles`, `getQueryParams`, `getPostParams`, `getServerParams`, 
  `getCookieParams` and `getHeaders` methods to return entire arrays.
- Added `getUploadedFile` and `hasUploadedFile` methods.
- Added `getRequestParts` and `getRequestPart` methods.
- Added unit tests, static analysis and GitHub Actions workflow.
- Tested up to PHP v8.5.

### Changed

- Improved performance of `getHeader`, `getIp`, `getUrl`, `getRequest`, `getRequestParts` and `getRequestPart` 
  by caching results while the request data they use is unchanged.

### Fixed

- Fixed `getHeader` not finding headers whose name differs in case, and returning `NULL` 
  instead of the default value when `getallheaders()` is not available.
- Fixed `isJson` and `wantsJson` passing `NULL` to `strtolower`.
- Fixed `isHttps` not detecting `HTTPS` server values other than `on`.
- Fixed `isCli` returning `true` for the PHP built-in web server.
- Fixed `hasBody` returning `false` for a body of `"0"`.
- Fixed `getRequest` and `getUrl` using an invalid `Host` header, and not falling back to `SERVER_NAME`.
- Fixed type errors when superglobal values are not strings.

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