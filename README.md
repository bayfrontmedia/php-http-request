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

- PHP `^8.0` (Tested up to `8.5`)

## Installation

```shell
composer require bayfrontmedia/php-http-request
```

## Tests

```shell
composer install
composer test
composer analyse
```

## Usage

**Request methods**

- [isValidMethod](#isvalidmethod)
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

- [getUploadedFiles](#getuploadedfiles)
- [getUploadedFile](#getuploadedfile)
- [hasUploadedFile](#hasuploadedfile)
- [getFile](#getfile)
- [hasFile](#hasfile)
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
- [setTrustedProxies](#settrustedproxies)
- [getIp](#getip)
- [isLocalhost](#islocalhost)
- [isCli](#iscli)
- [isJson](#isjson)
- [wantsJson](#wantsjson)
- [isHttps](#ishttps)
- [getRequestParts](#getrequestparts)
- [getRequestPart](#getrequestpart)
- [getRequest](#getrequest)
- [getUrl](#geturl)

<hr />

### isValidMethod

**Description:**

Is the request method (case-insensitive) one of the valid request methods.

Valid request methods are available as `METHOD_*` constants.

**Parameters:**

- `$method` (string)

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

if (Request::isValidMethod('PROPFIND')) {
    // Do something
}
```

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

```php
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

```php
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

```php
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

```php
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

```php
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

```php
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

```php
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

```php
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

```php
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

```php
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

```php
use Bayfront\HttpRequest\Request;

if (Request::isTrace()) {
    // Do something
}
```

<hr />

### getUploadedFiles

**Description:**

Get the entire `$_FILES` array.

**Parameters:**

- None

**Returns:**

- (array)

**Example:**

```php
use Bayfront\HttpRequest\Request;

print_r(Request::getUploadedFiles());
```

<hr />

### getUploadedFile

**Description:**

Returns value of single `$_FILES` array key in dot notation, with optional default value.

**Parameters:**

- `$key` (string)
- `$default = NULL` (mixed): Default value to return if array key is not found

**Returns:**

- (mixed)

**Example:**

```php
use Bayfront\HttpRequest\Request;

print_r(Request::getUploadedFile('avatar'));
```

<hr />

### hasUploadedFile

**Description:**

Checks if `$_FILES` array key exists in dot notation and is not `NULL`.

**Parameters:**

- `$key` (string)

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

if (Request::hasUploadedFile('avatar')) {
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

```php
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

```php
use Bayfront\HttpRequest\Request;

if (Request::hasFile('profile_photo')) {
    // Do something
}
```

<hr />

### getQueryParams

**Description:**

Get the entire `$_GET` array.

**Parameters:**

- None

**Returns:**

- (array)

**Example:**

```php
use Bayfront\HttpRequest\Request;

print_r(Request::getQueryParams());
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

```php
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

```php
use Bayfront\HttpRequest\Request;

if (Request::hasQuery('page')) {
    // Do something
}
```

<hr />

### getPostParams

**Description:**

Get the entire `$_POST` array.

**Parameters:**

- None

**Returns:**

- (array)

**Example:**

```php
use Bayfront\HttpRequest\Request;

print_r(Request::getPostParams());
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

```php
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

```php
use Bayfront\HttpRequest\Request;

if (Request::hasPost('username')) {
    // Do something
}
```

<hr />

### getServerParams

**Description:**

Get the entire `$_SERVER` array.

**Parameters:**

- None

**Returns:**

- (array)

**Example:**

```php
use Bayfront\HttpRequest\Request;

print_r(Request::getServerParams());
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

```php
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

```php
use Bayfront\HttpRequest\Request;

if (Request::hasServer('SERVER_NAME')) {
    // Do something
}
```

<hr />

### getCookieParams

**Description:**

Get the entire `$_COOKIE` array.

**Parameters:**

- None

**Returns:**

- (array)

**Example:**

```php
use Bayfront\HttpRequest\Request;

print_r(Request::getCookieParams());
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

```php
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

```php
use Bayfront\HttpRequest\Request;

if (Request::hasCookie('cart_id')) {
    // Do something
}
```

<hr />

### getHeaders

**Description:**

Get the entire request headers array.

Headers are taken from `getallheaders()` when available. Otherwise, they are built from the `HTTP_*` keys of `$_SERVER` (e.g. when running from the command line).

**Parameters:**

- None

**Returns:**

- (array)

**Example:**

```php
use Bayfront\HttpRequest\Request;

print_r(Request::getHeaders());
```

<hr />

### getHeader

**Description:**

Returns value of single header array key in dot notation or entire array, with optional default value.

If no exact match exists, the header name is matched case-insensitively.

**Parameters:**

- `$key = NULL` (string|null)
- `$default = NULL` (mixed): Default value to return if array key is not found

**Returns:**

- (mixed)

**Example:**

```php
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

```php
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

```php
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

```php
use Bayfront\HttpRequest\Request;

if (Request::hasBody()) {
    // Do something
}
```

<hr />

### getJson

**Description:**

Returns the decoded JSON content body of a request, or `NULL` if the body is empty or invalid.

**Parameters:**

- `$assoc = true` (bool): Return objects as associative arrays

**Returns:**

- (mixed)

**Example:**

```php
use Bayfront\HttpRequest\Request;

print_r(Request::getJson());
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

```php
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

```php
use Bayfront\HttpRequest\Request;

echo Request::getReferer();
```

<hr />

### getHost

**Description:**

Returns the request host from the `Host` header, with a fallback to `SERVER_NAME`.

An empty string is returned if the host is not a valid hostname or IP address (with optional port).

**Parameters:**

- None

**Returns:**

- (string)

**Example:**

```php
use Bayfront\HttpRequest\Request;

echo Request::getHost();
```

<hr />

### setTrustedProxies

**Description:**

Set the proxies whose forwarded headers are trusted by [getIp](#getip) and [isHttps](#ishttps). 
This also affects methods which use them, such as `isLocalhost`, `getRequestParts` and `getUrl`.

This should be called once, before any of these methods are used.

The proxy must set or overwrite `X-Forwarded-Proto`. Otherwise, a value sent by the client would be trusted.

**Parameters:**

- `$trusted_proxies` (array|null): Exact IP addresses or CIDR ranges (IPv4 or IPv6). 
  Use an empty array if the application is not behind a proxy, so forwarded headers are never used. 
  `NULL` restores the default behavior
- `$ip_headers = ['X-Forwarded-For']` (array): Headers used to detect the client IP address, in order of priority. 
  Only include headers which are set or appended to by your proxy. 
  Include `Forwarded` to parse the standard header, which is then also preferred for the protocol

**Returns:**

- (void)

**Throws:**

- `InvalidArgumentException`: If a trusted proxy is not a valid IP address or CIDR range

**Example:**

```php
use Bayfront\HttpRequest\Request;

// Not behind a proxy

Request::setTrustedProxies([]);

// Behind a proxy

Request::setTrustedProxies(['10.0.0.0/8']);

// Behind a proxy which uses another header

Request::setTrustedProxies(['10.0.0.0/8'], ['Forwarded']);
```

<hr />

### getIp

**Description:**

Returns the most probable IP of client with optional default value.

**Security:** By default, forwarded headers are trusted from any client, so the IP address can be spoofed. 
Do not use `getIp` or `isLocalhost` for security decisions (e.g. rate limiting or access control) 
unless [setTrustedProxies](#settrustedproxies) has been called.

Once trusted proxies are set:

- Forwarded headers are only used when `REMOTE_ADDR` is a trusted proxy. Otherwise, `REMOTE_ADDR` is returned.
- Forwarded addresses are read from right to left, and the first which is not a trusted proxy is returned.
- If no header has a usable address, `REMOTE_ADDR` is returned. This includes when every address is a trusted proxy.
- At most, the last 10 addresses of each header are evaluated.
- Ports are removed, and IPv4-mapped IPv6 addresses are converted to IPv4.

The IPv6 loopback address (`::1`) is always returned as `localhost`.

**Parameters:**

- `$default = ''` (string): Default IP address to return if none detected

**Returns:**

- (string)

**Example:**

```php
use Bayfront\HttpRequest\Request;

echo Request::getIp();
```

<hr />

### isLocalhost

**Description:**

Is the IP address a loopback address (`127.0.0.0/8`, `::1` or `localhost`).

When using the client's IP address, see the security note for [getIp](#getip).

**Parameters:**

- `$ip = NULL` (string|null): Defaults to the client's IP address

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

if (Request::isLocalhost()) {
    // Do something
}
```

<hr />

### isCli

**Description:**

Is the request originating from the command line.

The PHP built-in web server (`cli-server`) is not considered the command line.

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

<hr />

### isJson

**Description:**

Is the `Content-Type` header for this request JSON.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```php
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

```php
use Bayfront\HttpRequest\Request;

if (Request::wantsJson()) {
    // Do something
}
```

<hr />

### isHttps

**Description:**

Is connection HTTPS.

**Security:** By default, `X-Forwarded-Proto` is trusted from any client, so the result can be spoofed. 
This includes the protocol returned by `getRequestParts`, `getRequestPart`, `getRequest` and `getUrl`. 
Do not use it for security decisions unless [setTrustedProxies](#settrustedproxies) has been called.

Once trusted proxies are set:

- `X-Forwarded-Proto` (or `Forwarded`, if enabled) is only used when `REMOTE_ADDR` is a trusted proxy.
- If it has multiple values, the one from the same hop as the client's IP address is used.
- A `SERVER_PORT` of `443` is no longer considered HTTPS, as some servers take it from the client's `Host` header. 
  The server must set `HTTPS`.

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

if (Request::isHttps()) {
    // Do something
}
```

<hr />

### getRequestParts

**Description:**

Returns an array containing all the parts of the client's request.

The array keys correspond to the `PART_*` constants.

**Parameters:**

- None

**Returns:**

- (array)

**Example:**

```php
use Bayfront\HttpRequest\Request;

print_r(Request::getRequestParts());
```

<hr />

### getRequestPart

**Description:**

Returns the value of a specific part of the request, or an empty string if the part is invalid.

`Request::PART_QUERY` returns an array.

**Parameters:**

- `$part` (string): Any of the `PART_*` constants

**Returns:**

- (string|array)

**Example:**

```php
use Bayfront\HttpRequest\Request;

echo Request::getRequestPart(Request::PART_HOST);
```

<hr />

### getRequest

**Description:**

Returns array containing details of the client's request, or string of a specific part of the request.

**Parameters:**

- `$part = ''` (string): Which part of the request to return. Leaving this blank will return the entire array.

Valid `$part` values include any of the `PART_*` constants:

- `Request::PART_METHOD`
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

```php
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

```php
use Bayfront\HttpRequest\Request;

echo Request::getUrl();
```