## PHP HTTP request

Easily handle data from incoming HTTP requests.

- [License](#license)
- [Author](#author)
- [Requirements](#requirements)
- [Installation](#installation)
- [Tests](#tests)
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

## Tests

```shell
composer install
composer test
composer analyse
```

## Usage

**Construction**

- [Constructor](#construction)

**Request methods**

- [isValidMethod](#isvalidmethod)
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

- [getUploadedFiles](#getuploadedfiles)
- [getUploadedFile](#getuploadedfile)
- [hasUploadedFile](#hasuploadedfile)
- [getQueryParams](#getqueryparams)
- [getQuery](#getquery)
- [hasQuery](#hasquery)
- [getPostParams](#getpostparams)
- [getPost](#getpost)
- [hasPost](#haspost)
- [getServerParams](#getserverparams)
- [getServer](#getserver)
- [hasServer](#hasserver)
- [getCookieParams](#getcookieparams)
- [getCookie](#getcookie)
- [hasCookie](#hascookie)
- [getHeaders](#getheaders)
- [getHeader](#getheader)
- [hasHeader](#hasheader)
- [getBody](#getbody)
- [hasBody](#hasbody)
- [getJson](#getjson)

**Specific values**

- [getUserAgent](#getuseragent)
- [getReferer](#getreferer)
- [getHost](#gethost)
- [getIp](#getip)
- [isLocalhost](#islocalhost)
- [isCli](#iscli)
- [isJson](#isjson)
- [wantsJson](#wantsjson)
- [isHttps](#ishttps)
- [getRequestParts](#getrequestparts)
- [getRequestPart](#getrequestpart)
- [getUrl](#geturl)

## Construction

**Description:**

The class is instantiated with the data of a request. Any request data left as `null` is taken from the current request
(superglobals and `php://input`), so `new Request()` handles the current request.

Forwarded headers (`X-Forwarded-For`, `X-Forwarded-Proto`, `X-Forwarded-Host`, `Forwarded`, etc.) 
are only honored when `REMOTE_ADDR` matches one of the `$trusted_proxies`. If your application is behind 
a load balancer or reverse proxy, this must be set.

**Parameters:**

- `$trusted_proxies = []` (array): Exact IP addresses or CIDR ranges (IPv4 or IPv6) whose forwarded headers are trusted. 
  Use `*` to trust all
- `$allowed_hosts = []` (array): Allowed hostnames, without port. 
  When set, a host not in this list is replaced by the first allowed host
- `$ip_headers = ['X-Forwarded-For']` (array): Headers (names or `$_SERVER` keys), in order of priority, 
  used to detect the client IP address. Include `Forwarded` to parse the RFC 7239 header, 
  which is then also preferred for the protocol and host
- `$ignore_private_ips = false` (bool): Treat private and reserved IP addresses found in forwarded headers as proxies, skipping them. 
  Do not enable for applications used on an internal network, as a client with a private address could then spoof its IP
- `$server = null` (array|null): `$_SERVER` array. `REMOTE_ADDR`, `HTTPS`, `SERVER_NAME`, `REQUEST_METHOD`, 
  `REQUEST_URI` and `QUERY_STRING` are read from here
- `$get = null` (array|null): `$_GET` array
- `$post = null` (array|null): `$_POST` array
- `$cookie = null` (array|null): `$_COOKIE` array
- `$files = null` (array|null): `$_FILES` array
- `$body = null` (string|null): Request body. When `null`, it is read from `php://input` when first needed
- `$headers = null` (array|null): Request headers (case-insensitive keys). When `null`, they are taken from the current request, 
  or built from the `HTTP_*` keys of `$server` when `$server` is given. All headers, including forwarded headers, are read from here

**Throws:**

- `InvalidArgumentException`: If a trusted proxy is not a valid IP address or CIDR range

In production, set `$allowed_hosts` so that absolute URLs (e.g. in password reset emails) cannot be built 
from a `Host` header chosen by the client.

When forwarded headers contain several values, the protocol and host are taken from the same hop as the client's IP address, 
so values prepended by the client are ignored.

**Example:**

```php
use Bayfront\HttpRequest\Request;

// Current request, behind a trusted proxy

$request = new Request(
    trusted_proxies: ['10.0.0.0/8'],
    allowed_hosts: ['example.com'],
    ip_headers: ['Forwarded', 'X-Forwarded-For']
);

// Current request, using Cloudflare Tunnel

$request = new Request(
    trusted_proxies: ['127.0.0.1', '::1'],
    allowed_hosts: ['example.com', 'www.example.com'],
    ip_headers: ['CF-Connecting-IP', 'X-Forwarded-For']
);

// Custom data (e.g. for testing)

$request = new Request(
    server: ['REQUEST_METHOD' => 'POST'],
    body: '{"name":"John"}'
);
```

## isValidMethod

**Description:**

Is the request method (case-insensitive) one of the valid request methods.

Valid request methods are available as `METHOD_*` constants, which include:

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

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

if (!Request::isValidMethod($request->getMethod())) {
    // Do something
}
```

## getMethod

**Description:**

Returns current request method in uppercase.

A method without a `METHOD_*` constant (e.g. `PROPFIND`) is returned as-is; 
use [isValidMethod](#isvalidmethod) to check it. 
Falls back to `GET` only when the method is missing or invalid.

**Parameters:**

- None

**Returns:**

- (string)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

echo $request->getMethod();
```

## isConnect

**Description:**

Is current request method `CONNECT`.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

if ($request->isConnect()) {
    // Do something
}
```

## isDelete

**Description:**

Is current request method `DELETE`.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

if ($request->isDelete()) {
    // Do something
}
```

## isGet

**Description:**

Is current request method `GET`.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

if ($request->isGet()) {
    // Do something
}
```

## isHead

**Description:**

Is current request method `HEAD`.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

if ($request->isHead()) {
    // Do something
}
```

## isOptions

**Description:**

Is current request method `OPTIONS`.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

if ($request->isOptions()) {
    // Do something
}
```

## isPatch

**Description:**

Is current request method `PATCH`.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

if ($request->isPatch()) {
    // Do something
}
```

## isPost

**Description:**

Is current request method `POST`.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

if ($request->isPost()) {
    // Do something
}
```

## isPut

**Description:**

Is current request method `PUT`.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

if ($request->isPut()) {
    // Do something
}
```

## isTrace

**Description:**

Is current request method `TRACE`.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

if ($request->isTrace()) {
    // Do something
}
```

## getUploadedFiles

**Description:**

Get the entire `$_FILES` array.

**Parameters:**

- None

**Returns:**

- (array)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

print_r($request->getUploadedFiles());
```

## getUploadedFile

**Description:**

Returns value of single `$_FILES` array key in dot notation, with optional default value.

**Parameters:**

- `$key` (string)
- `$default = null` (mixed): Default value to return if array key is not found

**Returns:**

- (mixed)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

print_r($request->getUploadedFile('profile_photo'));
```

## hasUploadedFile

**Description:**

Checks if `$_FILES` array key exists in dot notation and is not `null`.

**Parameters:**

- `$key` (string)

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

if ($request->hasUploadedFile('profile_photo')) {
    // Do something
}
```

## getQueryParams

**Description:**

Get the entire `$_GET` array.

**Parameters:**

- None

**Returns:**

- (array)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

print_r($request->getQueryParams());
```

## getQuery

**Description:**

Returns value of single `$_GET` array key in dot notation, with optional default value.

**Parameters:**

- `$key` (string)
- `$default = null` (mixed): Default value to return if array key is not found

**Returns:**

- (mixed)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

$page = $request->getQuery('page');
```

## hasQuery

**Description:**

Checks if `$_GET` array key exists in dot notation and is not `null`.

**Parameters:**

- `$key` (string)

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

if ($request->hasQuery('page')) {
    // Do something
}
```

## getPostParams

**Description:**

Get the entire `$_POST` array.

**Parameters:**

- None

**Returns:**

- (array)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

print_r($request->getPostParams());
```

## getPost

**Description:**

Returns value of single `$_POST` array key in dot notation, with optional default value.

**Parameters:**

- `$key` (string)
- `$default = null` (mixed): Default value to return if array key is not found

**Returns:**

- (mixed)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

$name = $request->getPost('username');
```

## hasPost

**Description:**

Checks if `$_POST` array key exists in dot notation and is not `null`.

**Parameters:**

- `$key` (string)

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

if ($request->hasPost('username')) {
    // Do something
}
```

## getServerParams

**Description:**

Get the entire `$_SERVER` array.

**Parameters:**

- None

**Returns:**

- (array)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

print_r($request->getServerParams());
```

## getServer

**Description:**

Returns value of single `$_SERVER` array key in dot notation, with optional default value.

**Parameters:**

- `$key` (string)
- `$default = null` (mixed): Default value to return if array key is not found

**Returns:**

- (mixed)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

$server_name = $request->getServer('SERVER_NAME');
```

## hasServer

**Description:**

Checks if `$_SERVER` array key exists in dot notation and is not `null`.

**Parameters:**

- `$key` (string)

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

if ($request->hasServer('SERVER_NAME')) {
    // Do something
}
```

## getCookieParams

**Description:**

Get the entire `$_COOKIE` array.

**Parameters:**

- None

**Returns:**

- (array)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

print_r($request->getCookieParams());
```

## getCookie

**Description:**

Returns value of single `$_COOKIE` array key in dot notation, with optional default value.

**Parameters:**

- `$key` (string)
- `$default = null` (mixed): Default value to return if array key is not found

**Returns:**

- (mixed)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

$cart_id = $request->getCookie('cart_id');
```

## hasCookie

**Description:**

Checks if `$_COOKIE` array key exists in dot notation and is not `null`.

**Parameters:**

- `$key` (string)

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

if ($request->hasCookie('cart_id')) {
    // Do something
}
```

## getHeaders

**Description:**

Get the entire request headers array, with lowercase keys.

**Parameters:**

- None

**Returns:**

- (array)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

print_r($request->getHeaders());
```

## getHeader

**Description:**

Returns value of a single header (case-insensitive), with optional default value.

**Parameters:**

- `$key` (string)
- `$default = null` (mixed): Default value to return if header is not found

**Returns:**

- (mixed)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

$content_type = $request->getHeader('Content-Type');
```

## hasHeader

**Description:**

Checks if header (case-insensitive) exists and is not `null`.

**Parameters:**

- `$key` (string)

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

if ($request->hasHeader('Content-Type')) {
    // Do something
}
```

## getBody

**Description:**

Returns content body of a request.

**Parameters:**

- None

**Returns:**

- (string)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

print_r($request->getBody());
```

## hasBody

**Description:**

Checks if content body of a request exists.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

if ($request->hasBody()) {
    // Do something
}
```

## getJson

**Description:**

Returns the decoded JSON content body of a request, or `NULL` if the body is empty or invalid unless `$throw` is `true`.

**Parameters:**

- `$assoc = true` (bool): Return objects as associative arrays
- `$throw = false` (bool): Throw a `JsonException` on invalid JSON instead

**Returns:**

- (mixed)

**Throws:**

- `JsonException`

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

if ($request->isJson()) {
    $data = $request->getJson();
}
```

## getUserAgent

**Description:**

Returns client's user agent with optional default value.

**Parameters:**

- `$default = ''` (string): Default user agent to return if none exists

**Returns:**

- (string)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

echo $request->getUserAgent();
```

## getReferer

**Description:**

Returns client's referring URL with optional default value.

**Parameters:**

- `$default = ''` (string): Default referring URL to return if none exists

**Returns:**

- (string)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

echo $request->getReferer();
```

## getHost

**Description:**

Returns the request host, validated against allowed hosts (if set).

Behind a [trusted proxy](#construction), `X-Forwarded-Host` (or `Forwarded`, if enabled via [`ip_headers`](#construction) in the constructor) is used.
Falls back to `SERVER_NAME` when no `Host` header exists.
A host that is not a valid hostname or IP address (with optional port) is treated as not allowed,
and an empty string is returned if no allowed hosts are set.

**Parameters:**

- None

**Returns:**

- (string)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

echo $request->getHost();
```

## getIp

**Description:**

Returns the most probable IP of client with optional default value.

The address is normalized (no port, IPv4-mapped IPv6 converted to IPv4).
Forwarded headers are only used when the connection is from a [trusted proxy](#construction) as defined in the constructor.
Each forwarded chain is walked from the right, skipping trusted proxies. When a header yields no valid address,
the next header in [`ip_headers`](#construction) is used, then `REMOTE_ADDR`.
Loopback addresses are returned as-is (e.g. `::1`); use [isLocalhost](#islocalhost) to detect them. 
At most the last 10 addresses of a forwarded chain are evaluated.

**Parameters:**

- `$default = ''` (string): Default IP address to return if none detected

**Returns:**

- (string)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

echo $request->getIp();
```

## isLocalhost

**Description:**

Is the IP address a loopback address (`127.0.0.0/8` or `::1`).

**Parameters:**

- `$ip = null` (string|null): Defaults to the client's IP address

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

if ($request->isLocalhost()) {
    // Do something
}
```

## isCli

**Description:**

Is the request originating from the command line.

The PHP built-in web server (`cli-server`) is not considered the command line.
This method is static.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

if (Request::isCli()) {
    // Do something
}
```

## isJson

**Description:**

Is the `Content-Type` header for this request JSON (`application/json` or a `+json` media type).

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

if ($request->isJson()) {
    // Do something
}
```

## wantsJson

**Description:**

Does the `Accept` header for this request expect JSON (`application/json` or a `+json` media type).

Media ranges with a quality of `0` are ignored, as are wildcards.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

if ($request->wantsJson()) {
    // Do something
}
```

## isHttps

**Description:**

Is connection HTTPS.

`X-Forwarded-Proto` (or `Forwarded`, if enabled via [`ip_headers`](#construction)) is only used 
when the connection is from a [trusted proxy](#construction) as defined in the constructor.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

if ($request->isHttps()) {
    // Do something
}
```

## getRequestParts

**Description:**

Returns an array containing all the parts of the client's request.

The array keys correspond to the `PART_*` constants, which are:

- `Request::PART_METHOD`
- `Request::PART_PROTOCOL`
- `Request::PART_HOST`
- `Request::PART_PATH`
- `Request::PART_QUERY` (array)
- `Request::PART_QUERY_STRING`
- `Request::PART_URL`
- `Request::PART_FULL_URL`

**Parameters:**

- None

**Returns:**

- (array)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

$request_parts = $request->getRequestParts();
```

## getRequestPart

**Description:**

Returns the value of a specific part of the request, or an empty string if the part is invalid.

Valid `$part` values include any of the `PART_*` constants, which are:

- `Request::PART_METHOD`
- `Request::PART_PROTOCOL`
- `Request::PART_HOST`
- `Request::PART_PATH`
- `Request::PART_QUERY` (returns an array)
- `Request::PART_QUERY_STRING`
- `Request::PART_URL`
- `Request::PART_FULL_URL`

**Parameters:**

- `$part` (string): Which part of the request to return

**Returns:**

- (string|array)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

$path = $request->getRequestPart(Request::PART_PATH);
```

## getUrl

**Description:**

Returns current URL.

**Parameters:**

- `$include_query = false` (bool): Include the query string, if existing

**Returns:**

- (string)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

echo $request->getUrl();
```