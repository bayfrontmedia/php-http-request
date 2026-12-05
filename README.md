## PHP HTTP request

Easily handle data from incoming HTTP requests.

- [License](#license)
- [Author](#author)
- [Requirements](#requirements)
- [Installation](#installation)
- [Usage](#usage)

## License

This project is open source and available under the [MIT License](LICENSE).

## Author

<img src="https://cdn1.onbayfront.com/bfm/brand/bfm-logo.svg" alt="Bayfront Media" width="250" />

- [Bayfront Media homepage](https://www.bayfrontmedia.com?utm_source=github&amp;utm_medium=direct)
- [Bayfront Media GitHub](https://github.com/bayfrontmedia)

## Requirements

- PHP `^8.4`

## Installation

```
composer require bayfrontmedia/php-http-request
```

## Usage

**Request methods**

- [validateMethod](#validatemethod)
- [getMethod](#getmethod)
- [isConnect](#isconnect)
- [isDelete](#isdelete)
- [isGet](#isget)
- [isHead](#ishead)
- [isOptions](#isoptions)
- [isPatch](#ispatch)
- [isPost](#ispost)
- [isPut](#isput)
- [isTrace](#istrace)

**Data types**

- [getFile](#getfile)
- [hasFile](#hasfile)
- [getQuery](#getquery)
- [hasQuery](#hasquery)
- [getPost](#getpost)
- [hasPost](#haspost)
- [getServer](#getserver)
- [hasServer](#hasserver)
- [getCookie](#getcookie)
- [hasCookie](#hascookie)
- [getHeader](#getheader)
- [hasHeader](#hasheader)
- [getBody](#getbody)
- [hasBody](#hasbody)
- [getJson](#getjson)

**Specific values**

- [getUserAgent](#getuseragent)
- [getReferer](#getreferer)
- [setTrustedProxies](#settrustedproxies)
- [setAllowedHosts](#setallowedhosts)
- [getHost](#gethost)
- [setIpHeaders](#setipheaders)
- [setIgnorePrivateIps](#setignoreprivateips)
- [getIp](#getip)
- [isLocalhost](#islocalhost)
- [isCli](#iscli)
- [isJson](#isjson)
- [wantsJson](#wantsjson)
- [isHttps](#ishttps)
- [getRequest](#getrequest)
- [getUrl](#geturl)

<hr />

### validateMethod

**Description:**

Returns valid request method with a fallback to `GET`.

Valid request methods include:

- `CONNECT`
- `DELETE`
- `GET`
- `HEAD`
- `OPTIONS`
- `PATCH`
- `POST`
- `PUT`
- `TRACE`

**Parameters:**

- `$method` (string)

**Returns:**

- (string)

**Example:**

```
use Bayfront\HttpRequest\Request;

echo Request::validateMethod('GET');
```

<hr />

### getMethod

**Description:**

Returns current request method.

**Parameters:**

- None

**Returns:**

- (string)

**Example:**

```
use Bayfront\HttpRequest\Request;

echo Request::getMethod();
```

<hr />

### isConnect

**Description:**

Is current request method `CONNECT`.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```
use Bayfront\HttpRequest\Request;

if (Request::isConnect()) {
    // Do something
}
```

<hr />

### isDelete

**Description:**

Is current request method `DELETE`.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```
use Bayfront\HttpRequest\Request;

if (Request::isDelete()) {
    // Do something
}
```

<hr />

### isGet

**Description:**

Is current request method `GET`.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```
use Bayfront\HttpRequest\Request;

if (Request::isGet()) {
    // Do something
}
```

<hr />

### isHead

**Description:**

Is current request method `HEAD`.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```
use Bayfront\HttpRequest\Request;

if (Request::isHead()) {
    // Do something
}
```

<hr />

### isOptions

**Description:**

Is current request method `OPTIONS`.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```
use Bayfront\HttpRequest\Request;

if (Request::isOptions()) {
    // Do something
}
```

<hr />

### isPatch

**Description:**

Is current request method `PATCH`.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```
use Bayfront\HttpRequest\Request;

if (Request::isPatch()) {
    // Do something
}
```

<hr />

### isPost

**Description:**

Is current request method `POST`.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```
use Bayfront\HttpRequest\Request;

if (Request::isPost()) {
    // Do something
}
```

<hr />

### isPut

**Description:**

Is current request method `PUT`.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```
use Bayfront\HttpRequest\Request;

if (Request::isPut()) {
    // Do something
}
```

<hr />

### isTrace

**Description:**

Is current request method `TRACE`.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```
use Bayfront\HttpRequest\Request;

if (Request::isTrace()) {
    // Do something
}
```

<hr />

### getFile

**Description:**

Returns value of single `$_FILES` array key in dot notation or entire array, with optional default value.

**Parameters:**

- `$key = NULL` (string|null)
- `$default = NULL` (mixed): Default value to return if array key is not found

**Returns:**

- (mixed)

**Example:**

```
use Bayfront\HttpRequest\Request;

print_r(Request::getFile('profile_photo'));
```

<hr />

### hasFile

**Description:**

Checks if `$_FILES` array key exists in dot notation.

**Parameters:**

- `$key` (string)

**Returns:**

- (bool)

**Example:**

```
use Bayfront\HttpRequest\Request;

if (Request::hasFile('profile_photo')) {
    // Do something
}
```

<hr />

### getQuery

**Description:**

Returns value of single `$_GET` array key in dot notation or entire array, with optional default value.

**Parameters:**

- `$key = NULL` (string|null)
- `$default = NULL` (mixed): Default value to return if array key is not found

**Returns:**

- (mixed)

**Example:**

```
use Bayfront\HttpRequest\Request;

print_r(Request::getQuery());
```

<hr />

### hasQuery

**Description:**

Checks if `$_GET` array key exists in dot notation.

**Parameters:**

- `$key` (string)

**Returns:**

- (bool)

**Example:**

```
use Bayfront\HttpRequest\Request;

if (Request::hasQuery('page')) {
    // Do something
}
```

<hr />

### getPost

**Description:**

Returns value of single `$_POST` array key in dot notation or entire array, with optional default value.

**Parameters:**

- `$key = NULL` (string|null)
- `$default = NULL` (mixed): Default value to return if array key is not found

**Returns:**

- (mixed)

**Example:**

```
use Bayfront\HttpRequest\Request;

print_r(Request::getPost());
```

<hr />

### hasPost

**Description:**

Checks if `$_POST` array key exists in dot notation.

**Parameters:**

- `$key` (string)

**Returns:**

- (bool)

**Example:**

```
use Bayfront\HttpRequest\Request;

if (Request::hasPost('username')) {
    // Do something
}
```

<hr />

### getServer

**Description:**

Returns value of single `$_SERVER` array key in dot notation or entire array, with optional default value.

**Parameters:**

- `$key = NULL` (string|null)
- `$default = NULL` (mixed): Default value to return if array key is not found

**Returns:**

- (mixed)

**Example:**

```
use Bayfront\HttpRequest\Request;

print_r(Request::getServer());
```

<hr />

### hasServer

**Description:**

Checks if `$_SERVER` array key exists in dot notation.

**Parameters:**

- `$key` (string)

**Returns:**

- (bool)

**Example:**

```
use Bayfront\HttpRequest\Request;

if (Request::hasServer('SERVER_NAME')) {
    // Do something
}
```

<hr />

### getCookie

**Description:**

Returns value of single `$_COOKIE` array key in dot notation or entire array, with optional default value.

**Parameters:**

- `$key = NULL` (string|null)
- `$default = NULL` (mixed): Default value to return if array key is not found

**Returns:**

- (mixed)

**Example:**

```
use Bayfront\HttpRequest\Request;

print_r(Request::getCookie());
```

<hr />

### hasCookie

**Description:**

Checks if `$_COOKIE` array key exists in dot notation.

**Parameters:**

- `$key` (string)

**Returns:**

- (bool)

**Example:**

```
use Bayfront\HttpRequest\Request;

if (Request::hasCookie('cart_id')) {
    // Do something
}
```

<hr />

### getHeader

**Description:**

Returns value of single header array key in dot notation or entire array, with optional default value.

**Parameters:**

- `$key = NULL` (string|null)
- `$default = NULL` (mixed): Default value to return if array key is not found

**Returns:**

- (mixed)

**Example:**

```
use Bayfront\HttpRequest\Request;

print_r(Request::getHeader());
```

<hr />

### hasHeader

**Description:**

Checks if header array key exists in dot notation.

**Parameters:**

- `$key` (string)

**Returns:**

- (bool)

**Example:**

```
use Bayfront\HttpRequest\Request;

if (Request::hasHeader('Content-Type')) {
    // Do something
}
```

<hr />

### getBody

**Description:**

Returns content body of a request.

**Parameters:**

- None

**Returns:**

- (string)

**Example:**

```
use Bayfront\HttpRequest\Request;

print_r(Request::getBody());
```

<hr />

### hasBody

**Description:**

Checks if content body of a request exists.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```
use Bayfront\HttpRequest\Request;

if (Request::hasBody()) {
    // Do something
}
```

<hr />

### getJson

**Description:**

Returns the decoded JSON content body of a request, or `NULL` if the body is empty or invalid (unless `$throw` is `true`).

**Parameters:**

- `$assoc = true` (bool): Return objects as associative arrays
- `$throw = false` (bool): Throw a `JsonException` on invalid JSON

**Returns:**

- (mixed)

**Throws:**

- `JsonException`

**Example:**

```
use Bayfront\HttpRequest\Request;

if (Request::isJson()) {
    $data = Request::getJson();
}
```

<hr />

### getUserAgent

**Description:**

Returns client's user agent.

**Parameters:**

- None

**Returns:**

- (mixed): string|null

**Example:**

```
use Bayfront\HttpRequest\Request;

echo Request::getUserAgent();
```

<hr />

### getReferer

**Description:**

Returns client's referring URL.

**Parameters:**

- None

**Returns:**

- (mixed): string|null

**Example:**

```
use Bayfront\HttpRequest\Request;

echo Request::getReferer();
```

<hr />

### setTrustedProxies

**Description:**

Sets the proxies whose forwarded headers (`X-Forwarded-For`, `X-Forwarded-Proto`, etc.) are trusted.

Forwarded headers are only honored by [getIp](#getip) and [isHttps](#ishttps) when `REMOTE_ADDR` matches one of these. Otherwise, `REMOTE_ADDR` and `HTTPS` are used. If your application is behind a load balancer or reverse proxy, this must be set.

**Parameters:**

- `$proxies` (array): Exact IP addresses or CIDR ranges (IPv4 or IPv6). Use `*` to trust all proxies

**Returns:**

- (void)

**Example:**

```
use Bayfront\HttpRequest\Request;

Request::setTrustedProxies(['10.0.0.0/8', '192.168.1.5']);
```

<hr />

### setAllowedHosts

**Description:**

Sets the allowed hostnames (without port) to protect against host header injection.

When set, a `Host` header not in this list is ignored and the first allowed host is used by [getHost](#gethost), [getRequest](#getrequest) and [getUrl](#geturl).

**Parameters:**

- `$hosts` (array)

**Returns:**

- (void)

**Example:**

```
use Bayfront\HttpRequest\Request;

Request::setAllowedHosts(['example.com', 'www.example.com']);
```

<hr />

### getHost

**Description:**

Returns the request host, validated against the allowed hosts (if set). Behind a [trusted proxy](#settrustedproxies), `X-Forwarded-Host` (or `Forwarded`, if enabled via [setIpHeaders](#setipheaders)) is used. Falls back to `SERVER_NAME` when no `Host` header exists.

**Parameters:**

- None

**Returns:**

- (string)

**Example:**

```
use Bayfront\HttpRequest\Request;

echo Request::getHost();
```

<hr />

### setIpHeaders

**Description:**

Sets the headers, in order of priority, used by [getIp](#getip) to detect the client IP address. Headers are only used when the connection is from a [trusted proxy](#settrustedproxies).

Defaults to `X-Forwarded-For`. Including `Forwarded` (RFC 7239) parses its `for` values, and also makes it preferred over `X-Forwarded-Proto` and `X-Forwarded-Host` for [isHttps](#ishttps) and [getHost](#gethost).

**Parameters:**

- `$headers` (array): Header names (e.g. `CF-Connecting-IP`) or `$_SERVER` keys (e.g. `HTTP_CF_CONNECTING_IP`)

**Returns:**

- (void)

**Example:**

```
use Bayfront\HttpRequest\Request;

Request::setIpHeaders(['Forwarded', 'X-Forwarded-For']);
```

<hr />

### setIgnorePrivateIps

**Description:**

Sets whether private and reserved IP addresses found in forwarded headers are skipped by [getIp](#getip). Defaults to `false`.

Useful when the proxy chain is not fully listed in the [trusted proxies](#settrustedproxies). Do not enable for applications used on an internal network.

**Parameters:**

- `$ignore` (bool)

**Returns:**

- (void)

**Example:**

```
use Bayfront\HttpRequest\Request;

Request::setIgnorePrivateIps(true);
```

<hr />

### getIp

**Description:**

Returns the most probable IP of client with optional default value.

The address is normalized: any port or brackets are removed, and IPv4-mapped IPv6 addresses are converted to IPv4. Loopback addresses are returned as-is (e.g. `::1`); use [isLocalhost](#islocalhost) to detect them. At most the last 10 addresses of a forwarded chain are evaluated.

Forwarded headers (see [setIpHeaders](#setipheaders)) are only used when the connection is from a [trusted proxy](#settrustedproxies).

**Parameters:**

- `$default = ''` (string): Default IP address to return if none detected

**Returns:**

- (string)

**Example:**

```
use Bayfront\HttpRequest\Request;

echo Request::getIp();
```

<hr />

### isLocalhost

**Description:**

Is the IP address a loopback address (`127.0.0.0/8` or `::1`).

**Parameters:**

- `$ip = null` (string|null): Defaults to the client's IP address

**Returns:**

- (bool)

**Example:**

```
use Bayfront\HttpRequest\Request;

if (Request::isLocalhost()) {
    // Do something
}
```

<hr />

### isCli

**Description:**

Is the request originating from the command line.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```
use Bayfront\HttpRequest\Request;

if (Request::isCli()) {
    // Do something
}
```

<hr />

### isJson

**Description:**

Is the `Content-Type` header for this request JSON.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```
use Bayfront\HttpRequest\Request;

if (Request::isJson()) {
    // Do something
}
```

<hr />

### wantsJson

**Description:**

Does the `Accept` header for this request expect JSON.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```
use Bayfront\HttpRequest\Request;

if (Request::wantsJson()) {
    // Do something
}
```

<hr />

### isHttps

**Description:**

Is connection HTTPS.

`X-Forwarded-Proto` (or `Forwarded`, if enabled via [setIpHeaders](#setipheaders)) is only used when the connection is from a [trusted proxy](#settrustedproxies).

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```
use Bayfront\HttpRequest\Request;

if (Request::isHttps()) {
    // Do something
}
```

<hr />

### getRequest

**Description:**

Returns array containing details of the client's request, or string of a specific part of the request.

**Parameters:**

- `$part = ''` (string): Which part of the request to return. Leaving this blank will return the entire array.

Valid `$part` values include any of the `PART_*` constants:

- `Requst::PART_METHOD`
- `Request::PART_PROTOCOL`
- `Request::PART_HOST`
- `Request::PART_PATH`
- `Request::PART_QUERY`
- `Request::PART_QUERY_STRING`
- `Request::PART_URL`
- `Request::PART_FULL_URL`

**Returns:**

- (mixed): array|string

**Example:**

```
use Bayfront\HttpRequest\Request;

echo Request::getRequest(Request::PART_URL);
```

<hr />

### getUrl

**Description:**

Returns current URL.

**Parameters:**

- `$include_query = false` (bool): Include the query string, if existing

**Returns:**

- (string)

**Example:**

```
use Bayfront\HttpRequest\Request;

echo Request::getUrl();
```