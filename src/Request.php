<?php

declare(strict_types=1);

namespace Bayfront\HttpRequest;

use Bayfront\ArrayHelpers\Arr;
use InvalidArgumentException;
use JsonException;

class Request
{

    /*
     * |--------------------------------------------------------------------------
     * | Construction
     * |--------------------------------------------------------------------------
     */

    // Maximum number of forwarded addresses evaluated (counted from the right)

    private const int MAX_FORWARDED_HOPS = 10;

    // Binary prefix of IPv4-mapped IPv6 addresses (::ffff:0:0/96)

    private const string MAPPED_PREFIX = "\0\0\0\0\0\0\0\0\0\0\xff\xff";

    // Valid host (hostname or bracketed IPv6) with optional port

    private const string HOST_PATTERN = '/^(?:[a-z0-9_](?:[a-z0-9_.\-]*[a-z0-9_])?|\[[0-9a-f:.]+])(?::\d{1,5})?$/i';

    /** @var array<mixed> */
    private readonly array $server;

    /** @var array<mixed> */
    private readonly array $get;

    /** @var array<mixed> */
    private readonly array $post;

    /** @var array<mixed> */
    private readonly array $cookie;

    /** @var array<mixed> */
    private readonly array $files;

    /** @var array<mixed> Lowercase header names */
    private readonly array $headers;

    private readonly bool $trust_all_proxies;

    /** @var list<array{string, int}> List of [binary subnet, prefix bits] */
    private readonly array $trusted_proxies;

    /** @var list<string> */
    private readonly array $allowed_hosts;

    /** @var list<string> Lowercase header names */
    private readonly array $ip_headers;

    private ?string $body;

    // Values resolved once, when first needed

    private ?bool $from_trusted_proxy = NULL;

    /** @var list<array<string, string>>|null */
    private ?array $forwarded_elements = NULL;

    private bool $ip_resolved = false;
    private ?string $ip = NULL;

    /** @var array{method: string, protocol: string, host: string, path: string, query: array<mixed>, query_string: string, url: string, full_url: string}|null */
    private ?array $request_parts = NULL;

    /**
     * Any request data left as NULL is taken from the current request (superglobals and php://input).
     *
     * Forwarded headers (`X-Forwarded-For`, `X-Forwarded-Proto`, `X-Forwarded-Host`, `Forwarded`, etc.)
     * are only honored when `REMOTE_ADDR` matches one of the `$trusted_proxies`.
     *
     * If your application is behind a load balancer or reverse proxy, this must be set.
     *
     * @param array<string> $trusted_proxies Exact IPs or CIDR ranges (IPv4 or IPv6) whose forwarded headers are trusted. Use "*" to trust all
     * @param array<string> $allowed_hosts Allowed hostnames, without port. When set, a host not in this list is replaced by the first allowed host
     * @param array<string> $ip_headers Headers (names or `$_SERVER` keys), in order of priority, used to detect the client IP address. Include "Forwarded" to parse the RFC 7239 header, which is then also preferred for the protocol and host
     * @param bool $ignore_private_ips Treat private and reserved IP addresses found in forwarded headers as proxies, skipping them. Do not enable for applications used on an internal network, as a client with a private address could then spoof its IP
     * @param array<mixed>|null $server `$_SERVER` array. `REMOTE_ADDR`, `HTTPS`, `SERVER_NAME`, `REQUEST_METHOD`, `REQUEST_URI` and `QUERY_STRING` are read from here
     * @param array<mixed>|null $get `$_GET` array
     * @param array<mixed>|null $post `$_POST` array
     * @param array<mixed>|null $cookie `$_COOKIE` array
     * @param array<mixed>|null $files `$_FILES` array
     * @param string|null $body Request body. When NULL, it is read from php://input when first needed
     * @param array<mixed>|null $headers Request headers (case-insensitive keys). When NULL, they are taken from the current request, or built from the `HTTP_*` keys of `$server` when `$server` is given. All headers, including forwarded headers, are read from here
     * @throws InvalidArgumentException If a trusted proxy is not a valid IP address or CIDR range
     */
    public function __construct(
        array                 $trusted_proxies = [],
        array                 $allowed_hosts = [],
        array                 $ip_headers = ['X-Forwarded-For'],
        private readonly bool $ignore_private_ips = false,
        ?array                $server = NULL,
        ?array                $get = NULL,
        ?array                $post = NULL,
        ?array                $cookie = NULL,
        ?array                $files = NULL,
        ?string               $body = NULL,
        ?array                $headers = NULL
    )
    {

        $trust_all = false;
        $ranges = [];

        foreach ($trusted_proxies as $proxy) {

            $proxy = trim($proxy);

            if ($proxy === '*') {
                $trust_all = true;
                continue;
            }

            $range = self::parseRange($proxy);

            if (NULL === $range) {
                throw new InvalidArgumentException('Invalid trusted proxy: ' . $proxy);
            }

            $ranges[] = $range;

        }

        $this->trust_all_proxies = $trust_all;
        $this->trusted_proxies = $ranges;

        $this->allowed_hosts = array_values(array_filter(array_map(function (string $host): string {
            return strtolower(trim($host));
        }, $allowed_hosts)));

        $this->ip_headers = array_values(array_unique(array_map(function (string $header): string {

            $header = strtolower(str_replace('_', '-', trim($header)));

            return str_starts_with($header, 'http-') ? substr($header, 5) : $header;

        }, $ip_headers)));

        $this->server = $server ?? $_SERVER;
        $this->get = $get ?? $_GET;
        $this->post = $post ?? $_POST;
        $this->cookie = $cookie ?? $_COOKIE;
        $this->files = $files ?? $_FILES;
        $this->body = $body;

        $this->headers = NULL === $headers
            ? $this->resolveHeaders(NULL === $server)
            : array_change_key_case($headers);

    }

    /**
     * Returns request headers with lowercase keys.
     *
     * @param bool $use_globals
     * @return array<mixed>
     */
    private function resolveHeaders(bool $use_globals): array
    {

        if ($use_globals && function_exists('getallheaders')) {
            return array_change_key_case(getallheaders());
        }

        $headers = [];

        foreach ($this->server as $name => $value) {

            $name = (string)$name;

            if (str_starts_with($name, 'HTTP_')) {
                $name = substr($name, 5);
            } else if ($name !== 'CONTENT_TYPE' && $name !== 'CONTENT_LENGTH') {
                continue;
            }

            $headers[str_replace('_', '-', strtolower($name))] = $value;

        }

        return $headers;

    }

    /**
     * Returns a header as a string, joining multiple values with a comma, or NULL if not existing.
     *
     * @param string $name (Lowercase header name)
     * @return string|null
     */
    private function getHeaderLine(string $name): ?string
    {

        $value = $this->headers[$name] ?? NULL;

        if (is_array($value)) {
            $value = implode(', ', array_filter($value, 'is_scalar'));
        }

        return is_scalar($value) ? (string)$value : NULL;

    }

    /**
     * Returns a `$_SERVER` value as a string, or an empty string if not existing.
     *
     * @param string $key
     * @return string
     */
    private function getServerString(string $key): string
    {
        $value = $this->server[$key] ?? '';
        return is_scalar($value) ? (string)$value : '';
    }

    /*
     * |--------------------------------------------------------------------------
     * | Request methods
     * |--------------------------------------------------------------------------
     */

    // Valid request methods

    public const string METHOD_CONNECT = 'CONNECT';
    public const string METHOD_DELETE = 'DELETE';
    public const string METHOD_GET = 'GET';
    public const string METHOD_HEAD = 'HEAD';
    public const string METHOD_OPTIONS = 'OPTIONS';
    public const string METHOD_PATCH = 'PATCH';
    public const string METHOD_POST = 'POST';
    public const string METHOD_PUT = 'PUT';
    public const string METHOD_TRACE = 'TRACE';

    /**
     * Is the request method (case-insensitive) one of the valid request methods.
     *
     * Valid request methods are available as `METHOD_*` constants, which include:
     *
     * - `CONNECT`
     * - `DELETE`
     * - `GET`
     * - `HEAD`
     * - `OPTIONS`
     * - `PATCH`
     * - `POST`
     * - `PUT`
     * - `TRACE`
     *
     * @param string $method
     * @return bool
     */
    public static function isValidMethod(string $method): bool
    {

        return match (strtoupper($method)) {
            self::METHOD_CONNECT, self::METHOD_DELETE, self::METHOD_GET, self::METHOD_HEAD, self::METHOD_OPTIONS, self::METHOD_PATCH, self::METHOD_POST, self::METHOD_PUT, self::METHOD_TRACE => true,
            default => false,
        };

    }

    /**
     * Returns current request method in uppercase.
     *
     * A method without a `METHOD_*` constant (e.g. `PROPFIND`) is returned as-is;
     * use `isValidMethod` to check it.
     * Falls back to `GET` only when the method is missing or invalid.
     *
     * @return string
     */
    public function getMethod(): string
    {

        $method = $this->server['REQUEST_METHOD'] ?? NULL;

        if (is_string($method) && preg_match('/^[!#$%&\'*+\-.^_`|~0-9A-Za-z]+$/', $method)) {
            return strtoupper($method);
        }

        return self::METHOD_GET;

    }

    /**
     * Is current request method CONNECT.
     *
     * @return bool
     */
    public function isConnect(): bool
    {
        return $this->getMethod() === self::METHOD_CONNECT;
    }

    /**
     * Is current request method DELETE.
     *
     * @return bool
     */
    public function isDelete(): bool
    {
        return $this->getMethod() === self::METHOD_DELETE;
    }

    /**
     * Is current request method GET.
     *
     * @return bool
     */
    public function isGet(): bool
    {
        return $this->getMethod() === self::METHOD_GET;
    }

    /**
     * Is current request method HEAD.
     *
     * @return bool
     */
    public function isHead(): bool
    {
        return $this->getMethod() === self::METHOD_HEAD;
    }

    /**
     * Is current request method OPTIONS.
     *
     * @return bool
     */
    public function isOptions(): bool
    {
        return $this->getMethod() === self::METHOD_OPTIONS;
    }

    /**
     * Is current request method PATCH.
     *
     * @return bool
     */
    public function isPatch(): bool
    {
        return $this->getMethod() === self::METHOD_PATCH;
    }

    /**
     * Is current request method POST.
     *
     * @return bool
     */
    public function isPost(): bool
    {
        return $this->getMethod() === self::METHOD_POST;
    }

    /**
     * Is current request method PUT.
     *
     * @return bool
     */
    public function isPut(): bool
    {
        return $this->getMethod() === self::METHOD_PUT;
    }

    /**
     * Is current request method TRACE.
     *
     * @return bool
     */
    public function isTrace(): bool
    {
        return $this->getMethod() === self::METHOD_TRACE;
    }

    /*
     * |--------------------------------------------------------------------------
     * | Data types
     * |--------------------------------------------------------------------------
     */

    /**
     * Get the entire `$_FILES` array.
     *
     * @return array<mixed>
     */
    public function getUploadedFiles(): array
    {
        return $this->files;
    }

    /**
     * Returns value of single `$_FILES` array key in dot notation, with optional default value.
     *
     * @param string $key
     * @param mixed $default Default value to return if array key is not found
     * @return mixed
     */
    public function getUploadedFile(string $key, mixed $default = NULL): mixed
    {
        return Arr::get($this->files, $key, $default);
    }

    /**
     * Checks if `$_FILES` array key exists in dot notation and is not NULL.
     *
     * @param string $key
     * @return bool
     */
    public function hasUploadedFile(string $key): bool
    {
        return NULL !== $this->getUploadedFile($key);
    }

    /**
     * Get the entire `$_GET` array.
     *
     * @return array<mixed>
     */
    public function getQueryParams(): array
    {
        return $this->get;
    }

    /**
     * Returns value of single `$_GET` array key in dot notation, with optional default value.
     *
     * @param string $key
     * @param mixed $default Default value to return if array key is not found
     * @return mixed
     */
    public function getQuery(string $key, mixed $default = NULL): mixed
    {
        return Arr::get($this->get, $key, $default);
    }

    /**
     * Checks if `$_GET` array key exists in dot notation and is not NULL.
     *
     * @param string $key
     * @return bool
     */
    public function hasQuery(string $key): bool
    {
        return NULL !== $this->getQuery($key);
    }

    /**
     * Get the entire `$_POST` array.
     *
     * @return array<mixed>
     */
    public function getPostParams(): array
    {
        return $this->post;
    }

    /**
     * Returns value of single `$_POST` array key in dot notation, with optional default value.
     *
     * @param string $key
     * @param mixed $default Default value to return if array key is not found
     * @return mixed
     */
    public function getPost(string $key, mixed $default = NULL): mixed
    {
        return Arr::get($this->post, $key, $default);
    }

    /**
     * Checks if `$_POST` array key exists in dot notation and is not NULL.
     *
     * @param string $key
     * @return bool
     */
    public function hasPost(string $key): bool
    {
        return NULL !== $this->getPost($key);
    }

    /**
     * Get the entire `$_SERVER` array.
     *
     * @return array<mixed>
     */
    public function getServerParams(): array
    {
        return $this->server;
    }

    /**
     * Returns value of single `$_SERVER` array key in dot notation, with optional default value.
     *
     * @param string $key
     * @param mixed $default Default value to return if array key is not found
     * @return mixed
     */
    public function getServer(string $key, mixed $default = NULL): mixed
    {
        return Arr::get($this->server, $key, $default);
    }

    /**
     * Checks if `$_SERVER` array key exists in dot notation and is not NULL.
     *
     * @param string $key
     * @return bool
     */
    public function hasServer(string $key): bool
    {
        return NULL !== $this->getServer($key);
    }

    /**
     * Get the entire `$_COOKIE` array.
     *
     * @return array<mixed>
     */
    public function getCookieParams(): array
    {
        return $this->cookie;
    }

    /**
     * Returns value of single `$_COOKIE` array key in dot notation, with optional default value.
     *
     * @param string $key
     * @param mixed $default Default value to return if array key is not found
     * @return mixed
     */
    public function getCookie(string $key, mixed $default = NULL): mixed
    {
        return Arr::get($this->cookie, $key, $default);
    }

    /**
     * Checks if `$_COOKIE` array key exists in dot notation and is not NULL.
     *
     * @param string $key
     * @return bool
     */
    public function hasCookie(string $key): bool
    {
        return NULL !== $this->getCookie($key);
    }

    /**
     * Get the entire request headers array, with lowercase keys.
     *
     * @return array<mixed>
     */
    public function getHeaders(): array
    {
        return $this->headers;
    }

    /**
     * Returns value of a single header (case-insensitive), with optional default value.
     *
     * @param string $key
     * @param mixed $default Default value to return if header is not found
     * @return mixed
     */
    public function getHeader(string $key, mixed $default = NULL): mixed
    {
        return $this->headers[strtolower($key)] ?? $default;
    }

    /**
     * Checks if header (case-insensitive) exists and is not NULL.
     *
     * @param string $key
     * @return bool
     */
    public function hasHeader(string $key): bool
    {
        return NULL !== $this->getHeader($key);
    }

    /**
     * Returns content body of a request.
     *
     * @return string
     */
    public function getBody(): string
    {

        if (NULL === $this->body) {
            $this->body = file_get_contents('php://input') ?: '';
        }

        return $this->body;

    }

    /**
     * Checks if content body of a request exists.
     *
     * @return bool
     */
    public function hasBody(): bool
    {
        return '' !== $this->getBody();
    }

    /**
     * Returns the decoded JSON content body of a request, or `NULL` if the body is empty or invalid
     * unless `$throw` is `true`.
     *
     * @param bool $assoc Return objects as associative arrays
     * @param bool $throw Throw a `JsonException` on invalid JSON instead
     * @return mixed
     * @throws JsonException
     */
    public function getJson(bool $assoc = true, bool $throw = false): mixed
    {

        $body = $this->getBody();

        if ('' === $body) {
            return NULL;
        }

        if ($throw) {
            return json_decode($body, $assoc, 512, JSON_THROW_ON_ERROR);
        }

        return json_decode($body, $assoc);

    }

    /*
     * |--------------------------------------------------------------------------
     * | Specific values
     * |--------------------------------------------------------------------------
     */

    /**
     * Returns client's user agent with optional default value.
     *
     * @param string $default Default user agent to return if none exists
     * @return string
     */
    public function getUserAgent(string $default = ''): string
    {
        return $this->getHeaderLine('user-agent') ?? $default;
    }

    /**
     * Returns client's referring URL with optional default value.
     *
     * @param string $default Default referring URL to return if none exists
     * @return string
     */
    public function getReferer(string $default = ''): string
    {
        return $this->getHeaderLine('referer') ?? $default;
    }

    /**
     * Returns the request host, validated against allowed hosts (if set).
     *
     * Behind a trusted proxy, `X-Forwarded-Host` (or `Forwarded`, if enabled via `ip_headers` in the constructor) is used.
     * Falls back to `SERVER_NAME` when no `Host` header exists.
     * A host that is not a valid hostname or IP address (with optional port) is treated as not allowed,
     * and an empty string is returned if no allowed hosts are set.
     *
     * @return string
     */
    public function getHost(): string
    {

        $candidates = [];

        if ($this->isFromTrustedProxy()) {
            $candidates[] = $this->getForwardedValue('host', 'x-forwarded-host');
        }

        $candidates[] = $this->getHeaderLine('host');
        $candidates[] = $this->getServerString('SERVER_NAME');

        $host = '';

        foreach ($candidates as $candidate) {

            if (NULL !== $candidate && '' !== trim($candidate)) {
                $host = trim($candidate);
                break;
            }

        }

        if ('' !== $host && !preg_match(self::HOST_PATTERN, $host)) {
            $host = '';
        }

        if (empty($this->allowed_hosts)) {
            return $host;
        }

        if ('' !== $host && in_array(strtolower((string)preg_replace('/:\d+$/', '', $host)), $this->allowed_hosts, true)) {
            return $host;
        }

        return $this->allowed_hosts[0];

    }

    /**
     * Parses an exact IP or CIDR range into [binary subnet, prefix bits].
     * IPv4-mapped IPv6 ranges are converted to IPv4. Returns NULL if invalid.
     *
     * @param string $range
     * @return array{string, int}|null
     */
    private static function parseRange(string $range): ?array
    {

        $parts = explode('/', trim($range), 2);
        $subnet = $parts[0];
        $bits = $parts[1] ?? NULL;

        if (!filter_var($subnet, FILTER_VALIDATE_IP)) {
            return NULL;
        }

        $bin = (string)inet_pton($subnet);
        $max = strlen($bin) * 8;

        if (NULL === $bits) {
            $bits = $max;
        } else if (preg_match('/^\d{1,3}$/', $bits) && (int)$bits <= $max) {
            $bits = (int)$bits;
        } else {
            return NULL;
        }

        if ($max === 128 && $bits >= 96 && str_starts_with($bin, self::MAPPED_PREFIX)) {
            $bin = substr($bin, 12);
            $bits -= 96;
        }

        return [$bin, $bits];

    }

    /**
     * Is the normalized IP address within a range returned by parseRange.
     *
     * @param string $ip
     * @param array{string, int} $range
     * @return bool
     */
    private static function ipInRange(string $ip, array $range): bool
    {

        [$subnet, $bits] = $range;

        $ip = @inet_pton($ip);

        if (false === $ip || strlen($ip) !== strlen($subnet)) {
            return false;
        }

        $bytes = intdiv($bits, 8);

        if (substr($ip, 0, $bytes) !== substr($subnet, 0, $bytes)) {
            return false;
        }

        $remainder = $bits % 8;

        if ($remainder === 0) {
            return true;
        }

        $mask = (0xFF << (8 - $remainder)) & 0xFF;

        return (ord($ip[$bytes]) & $mask) === (ord($subnet[$bytes]) & $mask);

    }

    /**
     * Is the normalized IP address one of the trusted proxies.
     *
     * @param string $ip
     * @return bool
     */
    private function isTrustedProxy(string $ip): bool
    {

        if ($this->trust_all_proxies) {
            return true;
        }

        foreach ($this->trusted_proxies as $range) {

            if (self::ipInRange($ip, $range)) {
                return true;
            }

        }

        return false;

    }

    /**
     * Returns the normalized `REMOTE_ADDR`, or NULL if invalid.
     *
     * @return string|null
     */
    private function getRemoteAddr(): ?string
    {
        return self::normalizeIp($this->getServerString('REMOTE_ADDR'));
    }

    /**
     * Is the direct connection from a trusted proxy.
     *
     * @return bool
     */
    private function isFromTrustedProxy(): bool
    {

        if (NULL === $this->from_trusted_proxy) {

            $remote = $this->getRemoteAddr();

            $this->from_trusted_proxy = ($this->trust_all_proxies || !empty($this->trusted_proxies))
                && NULL !== $remote
                && $this->isTrustedProxy($remote);

        }

        return $this->from_trusted_proxy;

    }

    /**
     * Normalizes an IP address, removing any brackets or port and converting
     * IPv4-mapped IPv6 addresses to IPv4. Returns NULL if invalid.
     *
     * @param string $ip
     * @return string|null
     */
    private static function normalizeIp(string $ip): ?string
    {

        $ip = trim($ip);

        if (preg_match('/^\[(.+)](?::\d+)?$/', $ip, $m)) {
            $ip = $m[1];
        } else if (preg_match('/^(\d{1,3}(?:\.\d{1,3}){3}):\d+$/', $ip, $m)) {
            $ip = $m[1];
        }

        if (!filter_var($ip, FILTER_VALIDATE_IP)) {
            return NULL;
        }

        $bin = (string)inet_pton($ip);

        if (strlen($bin) === 16 && str_starts_with($bin, self::MAPPED_PREFIX)) {
            $bin = substr($bin, 12);
        }

        return inet_ntop($bin) ?: NULL;

    }

    /**
     * Splits a string on a delimiter, ignoring delimiters inside double quotes.
     *
     * @param string $string
     * @param string $delimiter
     * @return list<string>
     */
    private static function splitUnquoted(string $string, string $delimiter): array
    {

        $parts = [];
        $start = 0;
        $quoted = false;
        $length = strlen($string);

        for ($i = 0; $i < $length; $i++) {

            $char = $string[$i];

            if ($char === '\\' && $quoted) {
                $i++; // Skip escaped character
            } else if ($char === '"') {
                $quoted = !$quoted;
            } else if ($char === $delimiter && !$quoted) {
                $parts[] = substr($string, $start, $i - $start);
                $start = $i + 1;
            }

        }

        $parts[] = substr($string, $start);

        return $parts;

    }

    /**
     * Parses an RFC 7239 Forwarded header into a list of elements,
     * each an array of lowercase parameter names to values.
     *
     * @param string $value
     * @return list<array<string, string>>
     */
    private static function parseForwarded(string $value): array
    {

        $elements = [];

        foreach (self::splitUnquoted($value, ',') as $element) {

            $params = [];

            foreach (self::splitUnquoted($element, ';') as $pair) {

                $pair = explode('=', $pair, 2);

                if (count($pair) !== 2) {
                    continue;
                }

                $val = trim($pair[1]);

                if (strlen($val) >= 2 && str_starts_with($val, '"') && str_ends_with($val, '"')) {
                    $val = stripslashes(substr($val, 1, -1));
                }

                $params[strtolower(trim($pair[0]))] = $val;

            }

            if (!empty($params)) {
                $elements[] = $params;
            }

        }

        return $elements;

    }

    /**
     * Returns the parsed Forwarded header elements, or an empty array if the header
     * is not enabled via `ip_headers` or does not exist.
     *
     * @return list<array<string, string>>
     */
    private function getForwardedElements(): array
    {

        if (NULL === $this->forwarded_elements) {

            $value = in_array('forwarded', $this->ip_headers, true) ? $this->getHeaderLine('forwarded') : NULL;

            $this->forwarded_elements = NULL === $value ? [] : self::parseForwarded($value);

        }

        return $this->forwarded_elements;

    }

    /**
     * Walks a forwarded address chain from the right, skipping trusted proxies (and private or reserved
     * addresses if `ignore_private_ips` is enabled), and returns the index of the client's hop.
     *
     * The walk stops at the first address which is not skipped, even if it is invalid (e.g. "unknown"),
     * so that addresses to its left, which the client controls, are never used.
     * Returns NULL if every evaluated address was skipped.
     *
     * @param array<string> $chain
     * @return int|null
     */
    private function findClientHop(array $chain): ?int
    {

        $chain = array_values($chain);
        $min = max(0, count($chain) - self::MAX_FORWARDED_HOPS);

        for ($i = count($chain) - 1; $i >= $min; $i--) {

            $ip = self::normalizeIp((string)$chain[$i]);

            if (NULL !== $ip
                && ($this->isTrustedProxy($ip)
                    || ($this->ignore_private_ips && !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)))) {
                continue;
            }

            return $i;

        }

        return NULL;

    }

    /**
     * Returns the client's forwarded value from the Forwarded header (if enabled as an IP header)
     * or the legacy X-Forwarded-* header.
     *
     * The value is taken from the same hop as the client's address, as set by the first trusted proxy,
     * so values prepended by the client are ignored.
     * For legacy headers, the hop is located using `X-Forwarded-For`.
     *
     * @param string $param (Forwarded parameter name)
     * @param string $legacy_header (Lowercase legacy header name)
     * @return string|null
     */
    private function getForwardedValue(string $param, string $legacy_header): ?string
    {

        $elements = $this->getForwardedElements();

        if (!empty($elements)) {

            $index = $this->findClientHop(array_map(function (array $element): string {
                return $element['for'] ?? '';
            }, $elements)) ?? max(0, count($elements) - self::MAX_FORWARDED_HOPS);

            $value = $elements[$index][$param] ?? '';

            if ('' !== $value) {
                return $value;
            }

        }

        $value = $this->getHeaderLine($legacy_header);

        if (NULL === $value) {
            return NULL;
        }

        $values = array_map('trim', explode(',', $value));

        // Number of trusted hops to the right of the client in X-Forwarded-For

        $offset = 0;
        $xff = $this->getHeaderLine('x-forwarded-for');

        if (NULL !== $xff) {

            $chain = explode(',', $xff);
            $index = $this->findClientHop($chain) ?? max(0, count($chain) - self::MAX_FORWARDED_HOPS);
            $offset = count($chain) - 1 - $index;

        }

        $value = $values[max(0, count($values) - 1 - $offset)];

        return '' === $value ? NULL : $value;

    }

    /**
     * Returns the most probable IP of client with optional default value.
     *
     * The address is normalized (no port, IPv4-mapped IPv6 converted to IPv4).
     * Forwarded headers are only used when the connection is from a trusted proxy as defined in the constructor.
     * Each forwarded chain is walked from the right, skipping trusted proxies. When a header yields no valid address,
     * the next header in `ip_headers` is used, then `REMOTE_ADDR`.
     * Loopback addresses are returned as-is (e.g. `::1`); use `isLocalhost` to detect them.
     * At most the last 10 addresses of a forwarded chain are evaluated.
     *
     * @param string $default Default IP address to return if none detected
     * @return string
     */
    public function getIp(string $default = ''): string
    {

        if (!$this->ip_resolved) {
            $this->ip = $this->resolveIp();
            $this->ip_resolved = true;
        }

        return $this->ip ?? $default;

    }

    /**
     * Resolves the client IP, or NULL if none detected.
     *
     * @return string|null
     */
    private function resolveIp(): ?string
    {

        if ($this->isFromTrustedProxy()) {

            foreach ($this->ip_headers as $header) {

                if ($header === 'forwarded') {

                    $chain = array_map(function (array $element): string {
                        return $element['for'] ?? '';
                    }, $this->getForwardedElements());

                } else {

                    $value = $this->getHeaderLine($header);

                    if (NULL === $value) {
                        continue;
                    }

                    $chain = explode(',', $value);

                }

                $index = $this->findClientHop($chain);

                if (NULL === $index) {
                    continue;
                }

                $ip = self::normalizeIp($chain[$index]);

                if (NULL !== $ip) {
                    return $ip;
                }

            }

        }

        return $this->getRemoteAddr();

    }

    /**
     * Is the IP address a loopback address (127.0.0.0/8 or ::1).
     *
     * @param string|null $ip Defaults to the client's IP address
     * @return bool
     */
    public function isLocalhost(?string $ip = NULL): bool
    {

        $ip = NULL === $ip ? $this->getIp() : self::normalizeIp($ip);

        if (NULL === $ip || '' === $ip) {
            return false;
        }

        return $ip === '::1' || self::ipInRange($ip, ["\x7f\0\0\0", 8]);

    }

    /**
     * Is the request originating from the command line.
     *
     * The PHP built-in web server (`cli-server`) is not considered the command line.
     *
     * @return bool
     */
    public static function isCli(): bool
    {
        return PHP_SAPI === 'cli' || PHP_SAPI === 'phpdbg';
    }

    /**
     * Is the media type JSON (`application/json` or `+json` suffix).
     *
     * @param string $type
     * @return bool
     */
    private static function isJsonMediaType(string $type): bool
    {
        $type = strtolower(trim($type));
        return $type === 'application/json' || str_ends_with($type, '+json');
    }

    /**
     * Is the `Content-Type` header for this request JSON (`application/json` or a `+json` media type).
     *
     * @return bool
     */
    public function isJson(): bool
    {
        return self::isJsonMediaType(explode(';', $this->getHeaderLine('content-type') ?? '', 2)[0]);
    }

    /**
     * Does the `Accept` header for this request expect JSON (`application/json` or a `+json` media type).
     *
     * Media ranges with a quality of `0` are ignored, as are wildcards.
     *
     * @return bool
     */
    public function wantsJson(): bool
    {

        foreach (explode(',', $this->getHeaderLine('accept') ?? '') as $range) {

            $params = explode(';', $range);

            if (!self::isJsonMediaType((string)array_shift($params))) {
                continue;
            }

            foreach ($params as $param) {

                [$name, $value] = array_pad(explode('=', $param, 2), 2, '');

                if (strtolower(trim($name)) === 'q' && (float)trim($value) <= 0) {
                    continue 2;
                }

            }

            return true;

        }

        return false;

    }

    /**
     * Is connection HTTPS.
     *
     * `X-Forwarded-Proto` (or `Forwarded`, if enabled via `ip_headers` in the constructor)
     * is only used when the connection is from a trusted proxy as defined in the constructor.
     *
     * @return bool
     */
    public function isHttps(): bool
    {

        $https = $this->getServerString('HTTPS');

        if ('' !== $https && strtolower($https) !== 'off') {
            return true;
        }

        if ($this->isFromTrustedProxy()) {
            return strtolower($this->getForwardedValue('proto', 'x-forwarded-proto') ?? '') === 'https';
        }

        return false;

    }

    /*
     * Valid request parts used in getRequestPart method
     */

    public const string PART_METHOD = 'method';
    public const string PART_PROTOCOL = 'protocol';
    public const string PART_HOST = 'host';
    public const string PART_PATH = 'path';
    public const string PART_QUERY = 'query';
    public const string PART_QUERY_STRING = 'query_string';
    public const string PART_URL = 'url';
    public const string PART_FULL_URL = 'full_url';

    /**
     * Returns an array containing all the parts of the client's request.
     *
     * The array keys correspond to the `PART_*` constants, which are:
     *
     *   - PART_METHOD
     *   - PART_PROTOCOL
     *   - PART_HOST
     *   - PART_PATH
     *   - PART_QUERY (array)
     *   - PART_QUERY_STRING
     *   - PART_URL
     *   - PART_FULL_URL
     *
     * @return array{method: string, protocol: string, host: string, path: string, query: array<mixed>, query_string: string, url: string, full_url: string}
     */
    public function getRequestParts(): array
    {

        if (NULL !== $this->request_parts) {
            return $this->request_parts;
        }

        $protocol = $this->isHttps() ? 'https://' : 'http://';
        $host = $this->getHost();

        // Path (remove scheme and authority from absolute-form request targets)

        $uri = (string)preg_replace('#^[a-z][a-z0-9+.\-]*://[^/?\#]*#i', '', $this->getServerString('REQUEST_URI'), 1, $count);

        $path = explode('?', $uri, 2)[0];

        if ($count > 0 && '' === $path) {
            $path = '/';
        }

        // Use the original query string to avoid re-encoding or reordering

        $query_string = $this->getServerString('QUERY_STRING');

        $url = $protocol . $host . $path;

        return $this->request_parts = [
            self::PART_METHOD => $this->getMethod(),
            self::PART_PROTOCOL => $protocol,
            self::PART_HOST => $host,
            self::PART_PATH => $path,
            self::PART_QUERY => $this->getQueryParams(),
            self::PART_QUERY_STRING => $query_string,
            self::PART_URL => $url,
            self::PART_FULL_URL => '' === $query_string ? $url : $url . '?' . $query_string,
        ];

    }

    /**
     * Returns the value of a specific part of the request, or an empty string if the part is invalid.
     *
     * Valid $part values include any of the `PART_*` constants, which are:
     *
     *   - PART_METHOD
     *   - PART_PROTOCOL
     *   - PART_HOST
     *   - PART_PATH
     *   - PART_QUERY (returns an array)
     *   - PART_QUERY_STRING
     *   - PART_URL
     *   - PART_FULL_URL
     *
     * @param string $part Which part of the request to return
     * @return string|array<mixed>
     */
    public function getRequestPart(string $part): string|array
    {
        return $this->getRequestParts()[$part] ?? '';
    }

    /**
     * Returns current URL.
     *
     * @param bool $include_query Include the query string, if existing
     * @return string
     */
    public function getUrl(bool $include_query = false): string
    {
        return $this->getRequestParts()[$include_query ? self::PART_FULL_URL : self::PART_URL];
    }

}
