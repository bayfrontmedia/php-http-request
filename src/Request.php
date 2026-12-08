<?php /** @noinspection PhpPluralMixedCanBeReplacedWithArrayInspection */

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

    public const METHOD_CONNECT = 'CONNECT';
    public const METHOD_DELETE = 'DELETE';
    public const METHOD_GET = 'GET';
    public const METHOD_HEAD = 'HEAD';
    public const METHOD_OPTIONS = 'OPTIONS';
    public const METHOD_PATCH = 'PATCH';
    public const METHOD_POST = 'POST';
    public const METHOD_PUT = 'PUT';
    public const METHOD_TRACE = 'TRACE';

    /**
     * Is the request method (case-insensitive) one of the valid request methods.
     *
     * Valid request methods are available as METHOD_* constants.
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
     * Returns valid request method with a fallback to GET.
     *
     * @param string $method
     * @return string
     */
    public static function validateMethod(string $method): string
    {

        $method = strtoupper($method);

        return self::isValidMethod($method) ? $method : self::METHOD_GET;

    }

    /**
     * Returns current request method.
     *
     * @return string
     */
    public static function getMethod(): string
    {

        $method = self::getServer('REQUEST_METHOD', self::METHOD_GET);

        return self::validateMethod(is_string($method) ? $method : self::METHOD_GET);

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

    /**
     * Returns value of array key in dot notation or entire array, with optional default value.
     *
     * @param array<mixed> $array
     * @param string|null $key
     * @param mixed $default
     * @return mixed
     */
    private static function _getValue(array $array, ?string $key, mixed $default): mixed
    {

        if (NULL === $key) { // Return the entire array

            return $array;

        }

        return Arr::get($array, $key, $default); // Return a specific key

    }

    /**
     * Get the entire $_FILES array.
     *
     * @return array<mixed>
     */
    public static function getUploadedFiles(): array
    {
        return $_FILES;
    }

    /**
     * Returns value of single $_FILES array key in dot notation, with optional default value.
     *
     * @param string $key
     * @param mixed $default (Default value to return if array key is not found)
     * @return mixed
     */
    public static function getUploadedFile(string $key, mixed $default = NULL): mixed
    {
        return Arr::get(self::getUploadedFiles(), $key, $default);
    }

    /**
     * Checks if $_FILES array key exists in dot notation and is not NULL.
     *
     * @param string $key
     * @return bool
     */
    public static function hasUploadedFile(string $key): bool
    {
        return NULL !== self::getUploadedFile($key);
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
        return self::_getValue(self::getUploadedFiles(), $key, $default);
    }

    /**
     * Checks if $_FILES array key exists in dot notation.
     *
     * @param string $key
     * @return bool
     */
    public static function hasFile(string $key): bool
    {
        return (bool)self::getFile($key);
    }

    /**
     * Get the entire $_GET array.
     *
     * @return array<mixed>
     */

    public static function getQueryParams(): array
    {
        return $_GET;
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
        return self::_getValue(self::getQueryParams(), $key, $default);
    }

    /**
     * Checks if $_GET array key exists in dot notation.
     *
     * @param string $key
     * @return bool
     */
    public static function hasQuery(string $key): bool
    {
        return (bool)self::getQuery($key);
    }

    /**
     * Get the entire $_POST array.
     *
     * @return array<mixed>
     */
    public static function getPostParams(): array
    {
        return $_POST;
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
        return self::_getValue(self::getPostParams(), $key, $default);
    }

    /**
     * Checks if $_POST array key exists in dot notation.
     *
     * @param string $key
     * @return bool
     */
    public static function hasPost(string $key): bool
    {
        return (bool)self::getPost($key);
    }

    /**
     * Get the entire $_SERVER array.
     *
     * @return array<mixed>
     */
    public static function getServerParams(): array
    {
        return $_SERVER;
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
        return self::_getValue(self::getServerParams(), $key, $default);
    }

    /**
     * Checks if $_SERVER array key exists in dot notation.
     *
     * @param string $key
     * @return bool
     */
    public static function hasServer(string $key): bool
    {
        return (bool)self::getServer($key);
    }

    /**
     * Get the entire $_COOKIE array.
     *
     * @return array<mixed>
     */
    public static function getCookieParams(): array
    {
        return $_COOKIE;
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
        return self::_getValue(self::getCookieParams(), $key, $default);
    }

    /**
     * Checks if $_COOKIE array key exists in dot notation.
     *
     * @param string $key
     * @return bool
     */
    public static function hasCookie(string $key): bool
    {
        return (bool)self::getCookie($key);
    }

    /**
     * Get the entire request headers array.
     *
     * Headers are taken from getallheaders() when available.
     * Otherwise, they are built from the HTTP_* keys of $_SERVER (e.g. when running from the command line).
     *
     * @return array<mixed>
     */
    public static function getHeaders(): array
    {

        if (function_exists('getallheaders')) {
            return getallheaders();
        }

        $headers = [];

        foreach (self::getServerParams() as $name => $value) {

            $name = (string)$name;

            if (str_starts_with($name, 'HTTP_')) {
                $name = substr($name, 5);
            } else if ($name !== 'CONTENT_TYPE' && $name !== 'CONTENT_LENGTH') {
                continue;
            }

            $headers[str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', $name))))] = $value;

        }

        return $headers;

    }

    /**
     * Returns value of single header array key in dot notation or entire array, with optional default value.
     *
     * If no exact match exists, the header name is matched case-insensitively.
     *
     * @param string|null $key
     * @param mixed|null $default (Default value to return if array key is not found)
     * @return mixed
     */
    public static function getHeader(?string $key = NULL, mixed $default = NULL): mixed
    {

        if (NULL === $key) {
            return self::getHeaders();
        }

        /*
         * Without getallheaders(), look up a single header directly in $_SERVER
         * instead of building the entire headers array.
         * Names containing "_" or "." use the full lookup below to keep identical results.
         */

        if (!function_exists('getallheaders') && !str_contains($key, '_') && !str_contains($key, '.')) {

            $name = strtoupper(str_replace('-', '_', $key));
            $server = self::getServerParams();

            if ($name === 'CONTENT_TYPE' || $name === 'CONTENT_LENGTH') {
                return $server[$name] ?? $server['HTTP_' . $name] ?? $default;
            }

            return $server['HTTP_' . $name] ?? $default;

        }

        $headers = self::getHeaders();

        if (isset($headers[$key])) { // Exact match
            return $headers[$key];
        }

        $value = Arr::get($headers, $key);

        if (NULL !== $value) {
            return $value;
        }

        foreach ($headers as $name => $value) {

            if (NULL !== $value && strcasecmp((string)$name, $key) === 0) {
                return $value;
            }

        }

        return $default;

    }

    /**
     * Checks if header array key exists in dot notation.
     *
     * @param string $key
     * @return bool
     */
    public static function hasHeader(string $key): bool
    {
        return (bool)self::getHeader($key);
    }

    /**
     * Returns content body of a request.
     *
     * @return string
     */
    public static function getBody(): string
    {
        return (string)@file_get_contents('php://input');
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
     * Returns the decoded JSON content body of a request, or NULL if the body is empty or invalid.
     *
     * @param bool $assoc (Return objects as associative arrays)
     * @return mixed
     */
    public static function getJson(bool $assoc = true): mixed
    {

        $body = self::getBody();

        if ('' === $body) {
            return NULL;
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

        $user_agent = self::getServer('HTTP_USER_AGENT');

        return is_string($user_agent) ? $user_agent : NULL;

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

    // Valid host (hostname or bracketed IPv6) with optional port

    private const HOST_PATTERN = '/^(?:[a-z0-9_](?:[a-z0-9_.\-]*[a-z0-9_])?|\[[0-9a-f:.]+])(?::\d{1,5})?$/i';

    /**
     * Returns the request host from the Host header, with a fallback to SERVER_NAME.
     *
     * An empty string is returned if the host is not a valid hostname or IP address (with optional port).
     *
     * @return string
     */
    public static function getHost(): string
    {

        $host = '';

        foreach (['HTTP_HOST', 'SERVER_NAME'] as $key) {

            $value = self::getServer($key);

            if (is_string($value) && '' !== trim($value)) {
                $host = trim($value);
                break;
            }

        }

        if ('' !== $host && !preg_match(self::HOST_PATTERN, $host)) {
            return '';
        }

        return $host;

    }

    /*
     * Cached client IP, reused only while every $_SERVER value read by resolveIp is unchanged.
     * This keeps results correct when the superglobals change (tests, long-running worker processes).
     * When resolveIp reads a new value, add it to the key in getIp.
     */

    /** @var array<mixed>|null */
    private static ?array $ip_key = NULL;

    private static ?string $ip = NULL;

    /**
     * Returns the most probable IP of client with optional default value.
     *
     * @param string $default (Default IP address to return if none detected)
     * @return string
     */
    public static function getIp(string $default = ''): string
    {

        $server = self::getServerParams();

        $key = [
            $server['HTTP_CLIENT_IP'] ?? NULL,
            $server['HTTP_X_FORWARDED_FOR'] ?? NULL,
            $server['HTTP_X_FORWARDED'] ?? NULL,
            $server['HTTP_X_CLUSTER_CLIENT_IP'] ?? NULL,
            $server['HTTP_FORWARDED_FOR'] ?? NULL,
            $server['HTTP_FORWARDED'] ?? NULL,
            $server['REMOTE_ADDR'] ?? NULL,
        ];

        if ($key !== self::$ip_key) {
            self::$ip_key = $key;
            self::$ip = self::resolveIp();
        }

        return self::$ip ?? $default;

    }

    /**
     * Resolves the client IP, or NULL if none detected.
     *
     * @return string|null
     */
    private static function resolveIp(): ?string
    {

        $ip_keys = [
            'HTTP_CLIENT_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_FORWARDED',
            'HTTP_X_CLUSTER_CLIENT_IP',
            'HTTP_FORWARDED_FOR',
            'HTTP_FORWARDED',
            'REMOTE_ADDR'
        ];

        $server = self::getServerParams();

        foreach ($ip_keys as $key) {

            if (isset($server[$key]) && is_string($server[$key])) {

                foreach (explode(',', $server[$key]) as $ip) {

                    $ip = trim($ip);

                    if (filter_var($ip, FILTER_VALIDATE_IP)) {

                        if ($ip == '::1') { // Localhost will return ::1

                            return 'localhost';

                        }

                        return $ip;

                    }

                }

            }

        }

        return NULL;

    }

    /**
     * Is the IP address a loopback address (127.0.0.0/8, ::1 or "localhost").
     *
     * @param string|null $ip (Defaults to the client's IP address)
     * @return bool
     */
    public static function isLocalhost(?string $ip = NULL): bool
    {

        $ip = trim($ip ?? self::getIp());

        if (strtolower($ip) === 'localhost') {
            return true;
        }

        if (preg_match('/^\[(.+)](?::\d+)?$/', $ip, $matches)) { // Remove brackets and port from IPv6
            $ip = $matches[1];
        }

        if (!filter_var($ip, FILTER_VALIDATE_IP)) {
            return false;
        }

        $bin = (string)inet_pton($ip);

        if (strlen($bin) === 16 && str_starts_with($bin, "\0\0\0\0\0\0\0\0\0\0\xff\xff")) { // IPv4-mapped IPv6
            $bin = substr($bin, 12);
        }

        if (strlen($bin) === 4) {
            return ord($bin[0]) === 127;
        }

        return $bin === inet_pton('::1');

    }

    /**
     * Is the request originating from the command line.
     *
     * The PHP built-in web server (cli-server) is not considered the command line.
     *
     * @return bool
     */
    public static function isCli(): bool
    {

        if (PHP_SAPI === 'cli' || PHP_SAPI === 'phpdbg') {
            return true;
        }

        if (empty(self::getServer('REMOTE_ADDR', [])) && !self::hasServer('HTTP_USER_AGENT')) {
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

        $header = self::getHeader('Content-Type', '');

        return is_string($header) && str_contains(strtolower($header), 'json');

    }

    /**
     * Does the Accept header for this request expect JSON.
     *
     * @return bool
     */
    public static function wantsJson(): bool
    {

        $header = self::getHeader('Accept', '');

        return is_string($header) && str_contains(strtolower($header), 'json');

    }

    /**
     * Is connection HTTPS.
     *
     * @return bool
     */
    public static function isHttps(): bool
    {

        $https = self::getServer('HTTPS');

        if ((is_string($https) && '' !== $https && strtolower($https) !== 'off')
            || self::getServer('SERVER_PORT') == 443
            || self::getServer('HTTP_X_FORWARDED_PROTO') == 'https') {
            return true;
        }

        return false;
    }

    /*
     * Valid request parts used in getRequest method
     */

    public const PART_METHOD = 'method';
    public const PART_PROTOCOL = 'protocol';
    public const PART_HOST = 'host';
    public const PART_PATH = 'path';
    public const PART_QUERY = 'query';
    public const PART_QUERY_STRING = 'query_string';
    public const PART_URL = 'url';
    public const PART_FULL_URL = 'full_url';

    /*
     * Cached request parts, reused only while every input read by buildRequestParts is unchanged.
     * This keeps results correct when the superglobals change (tests, long-running worker processes).
     * When buildRequestParts (or a method it calls) reads a new value, add it to the key in getRequestParts.
     */

    /** @var array<mixed>|null */
    private static ?array $request_parts_key = NULL;

    /** @var array{method: string, protocol: string, host: string, path: string, query_string: string, query: array<mixed>, url: string, full_url: string}|null */
    private static ?array $request_parts = NULL;

    /**
     * Returns an array containing all the parts of the client's request.
     *
     * The array keys correspond to the PART_* constants.
     *
     * @return array{method: string, protocol: string, host: string, path: string, query_string: string, query: array<mixed>, url: string, full_url: string}
     */
    public static function getRequestParts(): array
    {

        $server = self::getServerParams();

        $key = [
            $server['HTTPS'] ?? NULL, // isHttps
            $server['SERVER_PORT'] ?? NULL, // isHttps
            $server['HTTP_X_FORWARDED_PROTO'] ?? NULL, // isHttps
            $server['HTTP_HOST'] ?? NULL, // getHost
            $server['SERVER_NAME'] ?? NULL, // getHost
            $server['REQUEST_URI'] ?? NULL,
            $server['REQUEST_METHOD'] ?? NULL, // getMethod
            self::getQueryParams(),
        ];

        if (NULL === self::$request_parts || $key !== self::$request_parts_key) {
            self::$request_parts_key = $key;
            self::$request_parts = self::buildRequestParts();
        }

        return self::$request_parts;

    }

    /**
     * Builds the request parts returned by getRequestParts.
     *
     * @return array{method: string, protocol: string, host: string, path: string, query_string: string, query: array<mixed>, url: string, full_url: string}
     */
    private static function buildRequestParts(): array
    {

        $protocol = self::isHttps() ? 'https://' : 'http://';

        $host = self::getHost();

        $uri = self::getServer('REQUEST_URI', '');

        $path = explode('?', is_string($uri) ? $uri : '', 2)[0];

        $query = self::getQueryParams();

        $query_string = empty($query) ? '' : http_build_query($query);

        $url = $protocol . $host . $path;

        return [
            self::PART_METHOD => self::getMethod(),
            self::PART_PROTOCOL => $protocol,
            self::PART_HOST => $host,
            self::PART_PATH => $path,
            self::PART_QUERY_STRING => $query_string,
            self::PART_QUERY => $query,
            self::PART_URL => $url,
            self::PART_FULL_URL => '' === $query_string ? $url : $url . '?' . $query_string,
        ];

    }

    /**
     * Returns the value of a specific part of the request, or an empty string if the part is invalid.
     *
     * Valid $part values include any of the PART_* constants.
     * PART_QUERY returns an array.
     *
     * @param string $part
     * @return string|array<mixed>
     */
    public static function getRequestPart(string $part): string|array
    {
        return self::getRequestParts()[$part] ?? '';
    }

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

        $return = self::getRequestParts();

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
        return self::getRequestParts()[$include_query ? self::PART_FULL_URL : self::PART_URL];
    }

}
