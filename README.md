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

**Construction**

- [Constructor](#construction)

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
- [getHost](#gethost)
- [getIp](#getip)
- [isLocalhost](#islocalhost)
- [isCli](#iscli)
- [isJson](#isjson)
- [wantsJson](#wantsjson)
- [isHttps](#ishttps)
- [getRequestParts](#getrequestparts)
- getRequestPart](#getrequestpart)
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
  When set, a `Host` header not in this list is replaced by the first allowed host
- `$ip_headers = ['X-Forwarded-For']` (array): Headers (names or `$_SERVER` keys), in order of priority, 
  used to detect the client IP address. Include `Forwarded` to parse the RFC 7239 header, 
  which is then also preferred for the protocol and host
- `$ignore_private_ips = false` (bool): Skip private and reserved IP addresses found in forwarded headers. 
  Do not enable for applications used on an internal network
- `$server = null` (array|null)
- `$get = null` (array|null)
- `$post = null` (array|null)
- `$cookie = null` (array|null)
- `$files = null` (array|null)
- `$body = null` (string|null)
- `$headers = null` (array|null)

**Example:**

```php
use Bayfront\HttpRequest\Request;

// Current request, behind a trusted proxy

$request = new Request(
    trusted_proxies: ['10.0.0.0/8'],
    allowed_hosts: ['example.com'],
    ip_headers: ['Forwarded', 'X-Forwarded-For']
);

// Custom data (e.g. for testing)

$request = new Request(
    server: ['REQUEST_METHOD' => 'POST'],
    body: '{"name":"John"}'
);
```

## validateMethod

**Description:**

Returns valid request method with a fallback to `GET`.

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

- (string)

**Example:**

```php
use Bayfront\HttpRequest\Request;

echo Request::validateMethod('GET');
```

## getMethod

**Description:**

Returns current request method.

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

## getFile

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

$request = new Request();

print_r($request->getFile('profile_photo'));
```

## hasFile

**Description:**

Checks if `$_FILES` array key exists in dot notation.

**Parameters:**

- `$key` (string)

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

if ($request->hasFile('profile_photo')) {
    // Do something
}
```

## getQuery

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

$request = new Request();

print_r($request->getQuery());
```

## hasQuery

**Description:**

Checks if `$_GET` array key exists in dot notation.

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

## getPost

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

$request = new Request();

print_r($request->getPost());
```

## hasPost

**Description:**

Checks if `$_POST` array key exists in dot notation.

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

## getServer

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

$request = new Request();

print_r($request->getServer());
```

## hasServer

**Description:**

Checks if `$_SERVER` array key exists in dot notation.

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

## getCookie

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

$request = new Request();

print_r($request->getCookie());
```

## hasCookie

**Description:**

Checks if `$_COOKIE` array key exists in dot notation.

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

## getHeader

**Description:**

Returns value of single header array key in dot notation or entire array, with optional default value.

**Parameters:**

- `$key = NULL` (string|null)
- `$default = NULL` (mixed): Default value to return if array key is not found

**Returns:**

- (mixed)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

print_r($request->getHeader());
```

## hasHeader

**Description:**

Checks if header array key exists in dot notation.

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
- `$throw = false` (bool): Throw a `JsonException` on invalid JSON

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

Returns client's user agent.

**Parameters:**

- None

**Returns:**

- (string|null)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

echo $request->getUserAgent();
```

## getReferer

**Description:**

Returns client's referring URL.

**Parameters:**

- None

**Returns:**

- (string|null)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

echo $request->getReferer();
```

## getHost

**Description:**

Returns the request host, validated against the allowed hosts (if set). 
Behind a [trusted proxy](#construction), `X-Forwarded-Host` (or `Forwarded`, if enabled via [`ip_headers`](#construction)) 
in the constructor is used. Falls back to `SERVER_NAME` when no `Host` header exists.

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

The address is normalized (no port, IPv4 mapped IPv6 converted to IPv4).
Forwarded headers are only used when the connection is from a [trusted proxy](#construction) as defined in the constructor.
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

**Parameters:**

- None

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\HttpRequest\Request;

$request = new Request();

if ($request->isCli()) {
    // Do something
}
```

## isJson

**Description:**

Is the `Content-Type` header for this request JSON.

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

Does the `Accept` header for this request expect JSON.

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
- `Request::PART_QUERY`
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

Returns the value of a specific part of the request.

Valid `$part` values include any of the `PART_*` constants, which are:

- `Request::PART_METHOD`
- `Request::PART_PROTOCOL`
- `Request::PART_HOST`
- `Request::PART_PATH`
- `Request::PART_QUERY`
- `Request::PART_QUERY_STRING`
- `Request::PART_URL`
- `Request::PART_FULL_URL`

**Parameters:**

- `$part` (string): Which part of the request to return. Defaults to an empty string.

**Returns:**

- (string)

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