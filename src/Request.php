<?php

namespace Bayfront\HttpRequest;

use Bayfront\ArrayHelpers\Arr;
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

    private readonly array $server;
    private readonly array $get;
    private readonly array $post;
    private readonly array $cookie;
    private readonly array $files;
    private readonly array $headers;
    private readonly array $trusted_proxies;
    private readonly array $allowed_hosts;
    private readonly array $ip_headers;
    private ?string $body;

    /**
     * Any request data left as NULL is taken from the current request (superglobals and php://input).
     *
     * Forwarded headers (`X-Forwarded-For`, `X-Forwarded-Proto`, `X-Forwarded-Host`, `Forwarded`, etc.)
     * are only honored when `REMOTE_ADDR` matches one of the `$trusted_proxies`.
     *
     * If your application is behind a load balancer or reverse proxy, this must be set.
     *
     * @param array $trusted_proxies Exact IPs or CIDR ranges (IPv4 or IPv6) whose forwarded headers are trusted. Use "*" to trust all
     * @param array $allowed_hosts Allowed hostnames, without port. When set, a `Host` header not in this list is replaced by the first allowed host
     * @param array $ip_headers Headers (names or `$_SERVER` keys), in order of priority, used to detect the client IP address. Include "Forwarded" to parse the RFC 7239 header, which is then also preferred for the protocol and host
     * @param bool $ignore_private_ips Skip private and reserved IP addresses found in forwarded headers. Do not enable for applications used on an internal network
     * @param array|null $server
     * @param array|null $get
     * @param array|null $post
     * @param array|null $cookie
     * @param array|null $files
     * @param string|null $body
     * @param array|null $headers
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

        $this->trusted_proxies = array_values($trusted_proxies);
        $this->allowed_hosts = array_map('strtolower', array_values($allowed_hosts));

        $this->ip_headers = array_values(array_unique(array_map(function ($header) {

            $header = strtoupper(str_replace('-', '_', trim((string)$header)));

            return str_starts_with($header, 'HTTP_') ? $header : 'HTTP_' . $header;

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
     * @return array
     */
    private function resolveHeaders(bool $use_globals): array
    {

        if ($use_globals && function_exists('getallheaders')) {
            return array_change_key_case(getallheaders());
        }

        $server = $use_globals ? $_SERVER : ($this->server ?? []);

        $headers = [];

        foreach ($server as $name => $value) {

            if (str_starts_with($name, 'HTTP_')) {
                $headers[str_replace('_', '-', strtolower(substr($name, 5)))] = $value;
            } else if ($name === 'CONTENT_TYPE' || $name === 'CONTENT_LENGTH') {
                $headers[str_replace('_', '-', strtolower($name))] = $value;
            }

        }

        return $headers;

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
     * Returns valid request method with a fallback to `GET`.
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
     * @return string
     */
    public static function validateMethod(string $method): string
    {

        $method = strtoupper($method);

        return match ($method) {
            self::METHOD_CONNECT, self::METHOD_DELETE, self::METHOD_GET, self::METHOD_HEAD, self::METHOD_OPTIONS, self::METHOD_PATCH, self::METHOD_POST, self::METHOD_PUT, self::METHOD_TRACE => $method,
            default => self::METHOD_GET,
        };

    }

    /**
     * Returns current request method.
     *
     * @return string
     */
    public function getMethod(): string
    {
        return self::validateMethod((string)$this->getServer('REQUEST_METHOD', 'GET'));
    }

    /**
     * Is current request method CONNECT.
     *
     * @return bool
     */
    public function isConnect(): bool
    {
        return $this->getMethod() == self::METHOD_CONNECT;
    }

    /**
     * Is current request method DELETE.
     *
     * @return bool
     */
    public function isDelete(): bool
    {
        return $this->getMethod() == self::METHOD_DELETE;
    }

    /**
     * Is current request method GET.
     *
     * @return bool
     */
    public function isGet(): bool
    {
        return $this->getMethod() == self::METHOD_GET;
    }

    /**
     * Is current request method HEAD.
     *
     * @return bool
     */
    public function isHead(): bool
    {
        return $this->getMethod() == self::METHOD_HEAD;
    }

    /**
     * Is current request method OPTIONS.
     *
     * @return bool
     */
    public function isOptions(): bool
    {
        return $this->getMethod() == self::METHOD_OPTIONS;
    }

    /**
     * Is current request method PATCH.
     *
     * @return bool
     */
    public function isPatch(): bool
    {
        return $this->getMethod() == self::METHOD_PATCH;
    }

    /**
     * Is current request method POST.
     *
     * @return bool
     */
    public function isPost(): bool
    {
        return $this->getMethod() == self::METHOD_POST;
    }

    /**
     * Is current request method PUT.
     *
     * @return bool
     */
    public function isPut(): bool
    {
        return $this->getMethod() == self::METHOD_PUT;
    }

    /**
     * Is current request method TRACE.
     *
     * @return bool
     */
    public function isTrace(): bool
    {
        return $this->getMethod() == self::METHOD_TRACE;
    }

    /*
     * |--------------------------------------------------------------------------
     * | Data types
     * |--------------------------------------------------------------------------
     */

    /**
     * Get the entire `$_FILES` array.
     *
     * @return array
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
     * Checks if `$_FILES` array key exists in dot notation.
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
     * @return array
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
     * Checks if `$_GET` array key exists in dot notation.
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
     * @return array
     */
    public function getPostParams(): array
    {
        return $this->post;
    }

    /**
     * Returns value of single `$_POST` array key in dot notation, with optional default value.
     *
     * @param string $key
     * @param mixed|null $default Default value to return if array key is not found
     * @return mixed
     */
    public function getPost(string $key, mixed $default = NULL): mixed
    {
        return Arr::get($this->post, $key, $default);
    }

    /**
     * Checks if `$_POST` array key exists in dot notation.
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
     * @return array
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
     * Checks if `$_SERVER` array key exists in dot notation.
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
     * @return array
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
     * Checks if `$_COOKIE` array key exists in dot notation.
     *
     * @param string $key
     * @return bool
     */
    public function hasCookie(string $key): bool
    {
        return NULL !== $this->getCookie($key);
    }

    /**
     * Get the entire request headers array.
     *
     * @return array
     */
    public function getHeaders(): array
    {
        return $this->headers;
    }

    /**
     * Returns value of single header array key (case-insensitive) in dot notation, with optional default value.
     *
     * @param string $key
     * @param mixed $default Default value to return if array key is not found
     * @return mixed
     */
    public function getHeader(string $key, mixed $default = NULL): mixed
    {
        return Arr::get($this->headers, strtolower($key), $default);
    }

    /**
     * Checks if header array key exists in dot notation.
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
     * Returns client's user agent.
     *
     * @return string|null
     */
    public function getUserAgent(): ?string
    {
        return $this->getServer('HTTP_USER_AGENT');
    }

    /**
     * Returns client's referring URL.
     *
     * @return string|null
     */
    public function getReferer(): ?string
    {
        return $this->getServer('HTTP_REFERER');
    }

    /**
     * Returns the request host, validated against allowed hosts (if set).
     * Behind a trusted proxy, `X-Forwarded-Host` (or `Forwarded`, if enabled via `ip_headers` in the constructor) is used.
     * Falls back to `SERVER_NAME` when no `Host` header exists.
     *
     * @return string
     */
    public function getHost(): string
    {

        $host = NULL;

        if ($this->isFromTrustedProxy()) {
            $host = $this->getForwardedValue('host', 'HTTP_X_FORWARDED_HOST');
        }

        $host ??= $this->server['HTTP_HOST'] ?? $this->server['SERVER_NAME'] ?? '';

        if (!is_string($host)) {
            return '';
        }

        if (empty($this->allowed_hosts)) {
            return $host;
        }

        $name = strtolower(preg_replace('/:\d+$/', '', $host));

        if (in_array($name, $this->allowed_hosts, true)) {
            return $host;
        }

        return $this->allowed_hosts[0];

    }

    /**
     * Does the IP address match an exact IP or CIDR range.
     *
     * @param string $ip
     * @param string $range
     * @return bool
     */
    private static function ipMatches(string $ip, string $range): bool
    {

        if ($range === '*') {
            return true;
        }

        [$subnet, $bits] = array_pad(explode('/', $range, 2), 2, NULL);

        $ip_bin = @inet_pton($ip);
        $subnet_bin = @inet_pton($subnet);

        if (false === $ip_bin || false === $subnet_bin || strlen($ip_bin) !== strlen($subnet_bin)) {
            return false;
        }

        $max = strlen($ip_bin) * 8;
        $bits = NULL === $bits ? $max : (int)$bits;

        if ($bits < 0 || $bits > $max) {
            return false;
        }

        $bytes = intdiv($bits, 8);

        if (substr($ip_bin, 0, $bytes) !== substr($subnet_bin, 0, $bytes)) {
            return false;
        }

        $remainder = $bits % 8;

        if ($remainder === 0) {
            return true;
        }

        $mask = (0xFF << (8 - $remainder)) & 0xFF;

        return (ord($ip_bin[$bytes]) & $mask) === (ord($subnet_bin[$bytes]) & $mask);

    }

    /**
     * Is the IP address one of the trusted proxies.
     *
     * @param string $ip
     * @return bool
     */
    private function isTrustedProxy(string $ip): bool
    {

        foreach ($this->trusted_proxies as $range) {

            if (self::ipMatches($ip, (string)$range)) {
                return true;
            }

        }

        return false;

    }

    /**
     * Is the direct connection from a trusted proxy.
     *
     * @return bool
     */
    private function isFromTrustedProxy(): bool
    {

        if (empty($this->trusted_proxies)) {
            return false;
        }

        $remote = $this->server['REMOTE_ADDR'] ?? NULL;

        $remote = is_string($remote) ? self::normalizeIp($remote) : NULL;

        return NULL !== $remote && $this->isTrustedProxy($remote);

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

        $bin = inet_pton($ip);

        if (false === $bin) {
            return NULL;
        }

        if (strlen($bin) === 16 && str_starts_with($bin, str_repeat("\0", 10) . "\xff\xff")) {
            $bin = substr($bin, 12);
        }

        return inet_ntop($bin);

    }

    /**
     * Splits a string on a delimiter, ignoring delimiters inside double quotes.
     *
     * @param string $string
     * @param string $delimiter
     * @return array
     */
    private static function splitUnquoted(string $string, string $delimiter): array
    {

        $parts = [];
        $current = '';
        $quoted = false;
        $escaped = false;

        foreach (str_split($string) as $char) {

            if ($escaped) {
                $escaped = false;
            } else if ($char === '\\' && $quoted) {
                $escaped = true;
            } else if ($char === '"') {
                $quoted = !$quoted;
            } else if ($char === $delimiter && !$quoted) {
                $parts[] = $current;
                $current = '';
                continue;
            }

            $current .= $char;

        }

        $parts[] = $current;

        return $parts;

    }

    /**
     * Parses an RFC 7239 Forwarded header into a list of elements,
     * each an array of lowercase parameter names to values.
     *
     * @param string $value
     * @return array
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
     * Returns the original client's forwarded value (first hop) from the Forwarded header
     * (if enabled as an IP header) or the legacy X-Forwarded-* header.
     *
     * @param string $param (Forwarded parameter name)
     * @param string $legacy_key ($_SERVER key of the legacy header)
     * @return string|null
     */
    private function getForwardedValue(string $param, string $legacy_key): ?string
    {

        if (in_array('HTTP_FORWARDED', $this->ip_headers, true)
            && is_string($this->server['HTTP_FORWARDED'] ?? NULL)) {

            foreach (self::parseForwarded($this->server['HTTP_FORWARDED']) as $element) {

                if (isset($element[$param]) && '' !== $element[$param]) {
                    return $element[$param];
                }

            }

        }

        $value = $this->server[$legacy_key] ?? NULL;

        if (!is_string($value)) {
            return NULL;
        }

        $value = trim(explode(',', $value)[0]);

        return '' === $value ? NULL : $value;

    }

    /**
     * Returns the most probable IP of client with optional default value.
     *
     * The address is normalized (no port, IPv4-mapped IPv6 converted to IPv4).
     * Forwarded headers are only used when the connection is from a trusted proxy as defined in the constructor.
     * Loopback addresses are returned as-is (e.g. `::1`); use `isLocalhost` to detect them.
     * At most the last 10 addresses of a forwarded chain are evaluated.
     *
     * @param string $default Default IP address to return if none detected
     * @return string
     */
    public function getIp(string $default = ''): string
    {

        $ip = NULL;

        if ($this->isFromTrustedProxy()) {

            $flags = $this->ignore_private_ips ? FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE : 0;

            foreach ($this->ip_headers as $key) {

                $value = $this->server[$key] ?? NULL;

                if (!is_string($value)) {
                    continue;
                }

                if ($key === 'HTTP_FORWARDED') {

                    $candidates = [];

                    foreach (self::parseForwarded($value) as $element) {

                        if (isset($element['for'])) {
                            $candidates[] = $element['for'];
                        }

                    }

                } else {

                    $candidates = explode(',', $value);

                }

                // Walk from the right, skipping trusted proxies

                $chain = array_slice($candidates, -self::MAX_FORWARDED_HOPS);

                foreach (array_reverse($chain) as $candidate) {

                    $candidate = self::normalizeIp($candidate);

                    if (NULL === $candidate
                        || $this->isTrustedProxy($candidate)
                        || !filter_var($candidate, FILTER_VALIDATE_IP, $flags)) {
                        continue;
                    }

                    $ip = $candidate;
                    break 2;

                }

            }

        }

        if (NULL === $ip) {

            $remote = $this->server['REMOTE_ADDR'] ?? NULL;

            $ip = is_string($remote) ? self::normalizeIp($remote) : NULL;

        }

        return $ip ?? $default;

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

        return self::ipMatches($ip, '127.0.0.0/8') || self::ipMatches($ip, '::1');

    }

    /**
     * Is the request originating from the command line.
     *
     * @return bool
     */
    public function isCli(): bool
    {
        return str_contains(php_sapi_name(), 'cli');
    }

    /**
     * Is the `Content-Type` header for this request JSON.
     *
     * @return bool
     */
    public function isJson(): bool
    {
        return str_contains(strtolower((string)$this->getHeader('Content-Type', '')), 'json');
    }

    /**
     * Does the Accept header for this request expect JSON.
     *
     * @return bool
     */
    public function wantsJson(): bool
    {
        return str_contains(strtolower((string)$this->getHeader('Accept', '')), 'json');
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

        $https = $this->server['HTTPS'] ?? '';

        if (is_string($https) && '' !== $https && strtolower($https) !== 'off') {
            return true;
        }

        if ($this->isFromTrustedProxy()) {

            return strtolower($this->getForwardedValue('proto', 'HTTP_X_FORWARDED_PROTO') ?? '') === 'https';

        }

        return false;

    }

    /*
     * Valid request parts used in getRequest method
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
     *   - PART_QUERY
     *   - PART_QUERY_STRING
     *   - PART_URL
     *   - PART_FULL_URL
     *
     * @return array
     */
    public function getRequestParts(): array
    {

        $return = [];

        // Method

        $return[self::PART_METHOD] = $this->getMethod();

        // Protocol

        $return[self::PART_PROTOCOL] = $this->isHttps() ? 'https://' : 'http://';

        // Host

        $return[self::PART_HOST] = $this->getHost();

        // Path

        $path = explode('?', (string)$this->getServer('REQUEST_URI', ''), 2);

        $return[self::PART_PATH] = $path[0];

        // Query

        $return[self::PART_QUERY] = $this->getQueryParams() ?? [];

        // Use the original query string to avoid re-encoding or reordering

        $return[self::PART_QUERY_STRING] = (string)$this->getServer('QUERY_STRING', '');

        // URL

        $return[self::PART_URL] = $return[self::PART_PROTOCOL] . $return[self::PART_HOST] . $return[self::PART_PATH];

        $return[self::PART_FULL_URL] = $return[self::PART_URL];

        if ($return[self::PART_QUERY_STRING] != '') {

            $return[self::PART_FULL_URL] = $return[self::PART_URL] . '?' . $return[self::PART_QUERY_STRING];

        }

        return $return;

    }

    /**
     * Returns the value of a specific part of the request.
     *
     * Valid $part values include any of the `PART_*` constants, which are:
     *
     *   - PART_METHOD
     *   - PART_PROTOCOL
     *   - PART_HOST
     *   - PART_PATH
     *   - PART_QUERY
     *   - PART_QUERY_STRING
     *   - PART_URL
     *   - PART_FULL_URL
     *
     * @param string $part Which part of the request to return. Defaults to an empty string.
     *
     * @return string
     */
    public function getRequestPart(string $part): string
    {
        return Arr::get($this->getRequestParts(), $part, '');
    }

    /**
     * Returns current URL.
     *
     * @param bool $include_query Include the query string, if existing
     * @return string
     */
    public function getUrl(bool $include_query = false): string
    {

        if (false === $include_query) {

            return $this->getRequestPart(self::PART_URL);

        }

        return $this->getRequestPart(self::PART_FULL_URL);

    }

}
