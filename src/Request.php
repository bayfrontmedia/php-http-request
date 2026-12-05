<?php

namespace Bayfront\HttpRequest;

use Bayfront\ArrayHelpers\Arr;

class Request
{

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
     * Returns valid request method with a fallback to GET.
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
    public static function getMethod(): string
    {
        return self::validateMethod(self::getServer('REQUEST_METHOD', 'GET'));
    }

    /**
     * Is current request method CONNECT.
     *
     * @return bool
     */
    public static function isConnect(): bool
    {
        return self::getMethod() == self::METHOD_CONNECT;
    }

    /**
     * Is current request method DELETE.
     *
     * @return bool
     */
    public static function isDelete(): bool
    {
        return self::getMethod() == self::METHOD_DELETE;
    }

    /**
     * Is current request method GET.
     *
     * @return bool
     */
    public static function isGet(): bool
    {
        return self::getMethod() == self::METHOD_GET;
    }

    /**
     * Is current request method HEAD.
     *
     * @return bool
     */
    public static function isHead(): bool
    {
        return self::getMethod() == self::METHOD_HEAD;
    }

    /**
     * Is current request method OPTIONS.
     *
     * @return bool
     */
    public static function isOptions(): bool
    {
        return self::getMethod() == self::METHOD_OPTIONS;
    }

    /**
     * Is current request method PATCH.
     *
     * @return bool
     */
    public static function isPatch(): bool
    {
        return self::getMethod() == self::METHOD_PATCH;
    }

    /**
     * Is current request method POST.
     *
     * @return bool
     */
    public static function isPost(): bool
    {
        return self::getMethod() == self::METHOD_POST;
    }

    /**
     * Is current request method PUT.
     *
     * @return bool
     */
    public static function isPut(): bool
    {
        return self::getMethod() == self::METHOD_PUT;
    }

    /**
     * Is current request method TRACE.
     *
     * @return bool
     */
    public static function isTrace(): bool
    {
        return self::getMethod() == self::METHOD_TRACE;
    }

    /*
     * |--------------------------------------------------------------------------
     * | Data types
     * |--------------------------------------------------------------------------
     */

    private const string TYPE_COOKIE = 'COOKIE';
    private const string TYPE_FILE = 'FILE';
    private const string TYPE_GET = 'GET';
    private const string TYPE_POST = 'POST';
    private const string TYPE_SERVER = 'SERVER';
    private const string TYPE_HEADER = 'HEADER';

    private static ?array $headers = NULL;

    /**
     * Returns request headers with lowercase keys.
     *
     * @return array
     */
    private static function getHeaders(): array
    {

        if (NULL === self::$headers) {

            if (function_exists('getallheaders')) {

                self::$headers = array_change_key_case(getallheaders(), CASE_LOWER);

            } else { // Build from $_SERVER (CLI, FPM, etc.)

                self::$headers = [];

                foreach ($_SERVER as $name => $value) {

                    if (str_starts_with($name, 'HTTP_')) {
                        self::$headers[str_replace('_', '-', strtolower(substr($name, 5)))] = $value;
                    } else if ($name === 'CONTENT_TYPE' || $name === 'CONTENT_LENGTH') {
                        self::$headers[str_replace('_', '-', strtolower($name))] = $value;
                    }

                }

            }

        }

        return self::$headers;

    }

    /**
     * Returns value of request type array key in dot notation or entire array, with optional default value.
     *
     * @param string $type (COOKIE, FILE, GET, POST, SERVER, HEADER)
     * @param string|null $key
     * @param mixed $default
     * @return mixed
     */
    private static function getType(string $type, ?string $key = NULL, mixed $default = NULL): mixed
    {

        // -------------------- Get correct type --------------------

        $array = match (strtoupper($type)) {
            self::TYPE_COOKIE => $_COOKIE,
            self::TYPE_FILE => $_FILES,
            self::TYPE_GET => $_GET,
            self::TYPE_POST => $_POST,
            self::TYPE_SERVER => $_SERVER,
            self::TYPE_HEADER => self::getHeaders(),
            default => NULL
        };

        // -------------------- Return the value --------------------

        if (NULL === $array) { // Type does not exist

            return NULL;

        }

        if (self::TYPE_HEADER === strtoupper($type) && NULL !== $key) {
            $key = strtolower($key);
        }

        if (NULL === $key) { // Return the entire array

            return $array;

        }

        return Arr::get($array, $key, $default); // Return a specific key

    }

    /**
     * Returns value of single $_FILES array key in dot notation or entire array, with optional default value.
     *
     * @param string|null $key
     * @param mixed|null $default (Default value to return if array key is not found)
     * @return mixed
     */
    public static function getFile(?string $key = NULL, mixed $default = NULL): mixed
    {
        return self::getType(self::TYPE_FILE, $key, $default);
    }

    /**
     * Checks if $_FILES array key exists in dot notation.
     *
     * @param string $key
     * @return bool
     */
    public static function hasFile(string $key): bool
    {
        return NULL !== self::getFile($key);
    }

    /**
     * Returns value of single $_GET array key in dot notation or entire array, with optional default value.
     *
     * @param string|null $key
     * @param mixed|null $default (Default value to return if array key is not found)
     * @return mixed
     */
    public static function getQuery(?string $key = NULL, mixed $default = NULL): mixed
    {
        return self::getType(self::TYPE_GET, $key, $default);
    }

    /**
     * Checks if $_GET array key exists in dot notation.
     *
     * @param string $key
     * @return bool
     */
    public static function hasQuery(string $key): bool
    {
        return NULL !== self::getQuery($key);
    }

    /**
     * Returns value of single $_POST array key in dot notation or entire array, with optional default value.
     *
     * @param string|null $key
     * @param mixed|null $default (Default value to return if array key is not found)
     * @return mixed
     */
    public static function getPost(?string $key = NULL, mixed $default = NULL): mixed
    {
        return self::getType(self::TYPE_POST, $key, $default);
    }

    /**
     * Checks if $_POST array key exists in dot notation.
     *
     * @param string $key
     * @return bool
     */
    public static function hasPost(string $key): bool
    {
        return NULL !== self::getPost($key);
    }

    /**
     * Returns value of single $_SERVER array key in dot notation or entire array, with optional default value.
     *
     * @param string|null $key
     * @param mixed|null $default (Default value to return if array key is not found)
     * @return mixed
     */
    public static function getServer(?string $key = NULL, mixed $default = NULL): mixed
    {
        return self::getType(self::TYPE_SERVER, $key, $default);
    }

    /**
     * Checks if $_SERVER array key exists in dot notation.
     *
     * @param string $key
     * @return bool
     */
    public static function hasServer(string $key): bool
    {
        return NULL !== self::getServer($key);
    }

    /**
     * Returns value of single $_COOKIE array key in dot notation or entire array, with optional default value.
     *
     * @param string|null $key
     * @param mixed|null $default (Default value to return if array key is not found)
     * @return mixed
     */
    public static function getCookie(?string $key = NULL, mixed $default = NULL): mixed
    {
        return self::getType(self::TYPE_COOKIE, $key, $default);
    }

    /**
     * Checks if $_COOKIE array key exists in dot notation.
     *
     * @param string $key
     * @return bool
     */
    public static function hasCookie(string $key): bool
    {
        return NULL !== self::getCookie($key);
    }

    /**
     * Returns value of single header array key in dot notation or entire array, with optional default value.
     *
     * @param string|null $key
     * @param mixed|null $default (Default value to return if array key is not found)
     * @return mixed
     */
    public static function getHeader(?string $key = NULL, mixed $default = NULL): mixed
    {
        return self::getType(self::TYPE_HEADER, $key, $default);
    }

    /**
     * Checks if header array key exists in dot notation.
     *
     * @param string $key
     * @return bool
     */
    public static function hasHeader(string $key): bool
    {
        return NULL !== self::getHeader($key);
    }

    private static ?string $body = NULL;

    /**
     * Returns content body of a request.
     *
     * @return string
     */
    public static function getBody(): string
    {

        if (NULL === self::$body) {
            self::$body = file_get_contents('php://input') ?: '';
        }

        return self::$body;

    }

    /**
     * Checks if content body of a request exists.
     *
     * @return bool
     */
    public static function hasBody(): bool
    {
        return '' !== self::getBody();
    }

    /**
     * Returns the decoded JSON content body of a request.
     *
     * @param bool $assoc (Return objects as associative arrays)
     * @param bool $throw (Throw a JsonException on invalid JSON instead of returning NULL)
     * @return mixed
     * @throws \JsonException
     */
    public static function getJson(bool $assoc = true, bool $throw = false): mixed
    {

        $body = self::getBody();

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
    public static function getUserAgent(): ?string
    {
        return self::getServer('HTTP_USER_AGENT');
    }

    /**
     * Returns client's referring URL.
     *
     * @return mixed (string|null)
     */
    public static function getReferer(): mixed
    {
        return self::getServer('HTTP_REFERER');
    }

    /*
     * |--------------------------------------------------------------------------
     * | Trusted proxies and hosts
     * |--------------------------------------------------------------------------
     */

    private static array $trusted_proxies = [];
    private static array $allowed_hosts = [];

    /**
     * Sets the proxies (exact IPs or CIDR ranges) whose forwarded headers are trusted.
     *
     * Forwarded headers (X-Forwarded-For, X-Forwarded-Proto, etc.) are only honored
     * when REMOTE_ADDR matches one of these. Use "*" to trust all proxies.
     *
     * @param array $proxies
     * @return void
     */
    public static function setTrustedProxies(array $proxies): void
    {
        self::$trusted_proxies = array_values($proxies);
    }

    /**
     * Sets the allowed hostnames (without port). When set, a Host header not in this list
     * is ignored and the first allowed host is used instead.
     *
     * @param array $hosts
     * @return void
     */
    public static function setAllowedHosts(array $hosts): void
    {
        self::$allowed_hosts = array_map('strtolower', array_values($hosts));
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
    private static function isTrustedProxy(string $ip): bool
    {

        foreach (self::$trusted_proxies as $range) {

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
    private static function isFromTrustedProxy(): bool
    {

        $remote = $_SERVER['REMOTE_ADDR'] ?? NULL;

        return !empty(self::$trusted_proxies) && is_string($remote) && self::isTrustedProxy($remote);

    }

    /**
     * Returns the most probable IP of client with optional default value.
     *
     * Forwarded headers are only used when the connection is from a trusted proxy.
     *
     * @param string $default (Default IP address to return if none detected)
     * @return string
     */
    public static function getIp(string $default = ''): string
    {

        $remote = $_SERVER['REMOTE_ADDR'] ?? NULL;

        $ip = NULL;

        if (self::isFromTrustedProxy()) {

            foreach (['HTTP_X_FORWARDED_FOR', 'HTTP_CLIENT_IP', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR'] as $key) {

                $value = $_SERVER[$key] ?? NULL;

                if (!is_string($value)) {
                    continue;
                }

                // Walk from the right, skipping trusted proxies

                foreach (array_reverse(explode(',', $value)) as $candidate) {

                    $candidate = trim($candidate);

                    if (!filter_var($candidate, FILTER_VALIDATE_IP) || self::isTrustedProxy($candidate)) {
                        continue;
                    }

                    $ip = $candidate;
                    break 2;

                }

            }

        }

        if (NULL === $ip && is_string($remote) && filter_var($remote, FILTER_VALIDATE_IP)) {
            $ip = $remote;
        }

        if (NULL === $ip) {
            return $default;
        }

        if ($ip == '::1') { // Localhost will return ::1
            return 'localhost';
        }

        return $ip;

    }

    /**
     * Is the request originating from the command line.
     *
     * @return bool
     */
    public static function isCli(): bool
    {

        if (str_contains(php_sapi_name(), 'cli')) {
            return true;
        }

        return false;

    }

    /**
     * Is the Content-Type header for this request JSON.
     *
     * @return bool
     */
    public static function isJson(): bool
    {
        return str_contains(strtolower((string)self::getHeader('Content-Type', '')), 'json');
    }

    /**
     * Does the Accept header for this request expect JSON.
     *
     * @return bool
     */
    public static function wantsJson(): bool
    {
        return str_contains(strtolower((string)self::getHeader('Accept', '')), 'json');
    }

    /**
     * Returns the request host, validated against allowed hosts (if set).
     *
     * @return string
     */
    public static function getHost(): string
    {

        $host = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? '';

        if (!is_string($host)) {
            return '';
        }

        if (empty(self::$allowed_hosts)) {
            return $host;
        }

        $name = strtolower(preg_replace('/:\d+$/', '', $host));

        if (in_array($name, self::$allowed_hosts, true)) {
            return $host;
        }

        return self::$allowed_hosts[0];

    }

    /**
     * Is connection HTTPS.
     *
     * @return bool
     */
    public static function isHttps(): bool
    {

        $https = $_SERVER['HTTPS'] ?? '';

        if (is_string($https) && '' !== $https && strtolower($https) !== 'off') {
            return true;
        }

        if (self::isFromTrustedProxy()) {

            $proto = $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '';

            return is_string($proto) && strtolower(trim(explode(',', $proto)[0])) === 'https';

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
     * Returns array containing details of the client's request, or string of a specific part of the request.
     *
     * @param string $part (Which part of the request to return. Leaving this blank will return the entire array)
     *
     * Valid $part values include any of the PART_* constants:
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
     * @return mixed (array|string)
     */
    public static function getRequest(string $part = ''): mixed
    {

        $return = [];

        // Method

        $return[self::PART_METHOD] = self::getMethod();

        // Protocol

        if (self::isHttps()) {

            $return[self::PART_PROTOCOL] = 'https://';

        } else {

            $return[self::PART_PROTOCOL] = 'http://';

        }

        // Host

        $return[self::PART_HOST] = self::getHost();

        // Path

        $path = explode('?', self::getServer('REQUEST_URI', ''), 2);

        $return[self::PART_PATH] = $path[0];

        // Query

        $return[self::PART_QUERY] = self::getQuery() ?? [];

        // Use the original query string to avoid re-encoding or reordering

        $return[self::PART_QUERY_STRING] = (string)self::getServer('QUERY_STRING', '');

        // URL

        $return[self::PART_URL] = $return[self::PART_PROTOCOL] . $return[self::PART_HOST] . $return[self::PART_PATH];

        $return[self::PART_FULL_URL] = $return[self::PART_URL];

        if ($return[self::PART_QUERY_STRING] != '') {

            $return[self::PART_FULL_URL] = $return[self::PART_URL] . '?' . $return[self::PART_QUERY_STRING];

        }

        return Arr::get($return, $part, $return); // Return desired key, defaults to entire array

    }

    /**
     * Returns current URL.
     *
     * @param bool $include_query (Include the query string, if existing)
     * @return string
     */
    public static function getUrl(bool $include_query = false): string
    {

        if (false === $include_query) {

            return self::getRequest(self::PART_URL);

        }

        return self::getRequest(self::PART_FULL_URL);

    }

}