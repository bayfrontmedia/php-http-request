<?php /** @noinspection PhpPluralMixedCanBeReplacedWithArrayInspection */

namespace Bayfront\HttpRequest;

use Bayfront\ArrayHelpers\Arr;
use InvalidArgumentException;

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
     * Trusted proxies used by getIp and isHttps. NULL until setTrustedProxies is called,
     * in which case forwarded headers are trusted from any client.
     */

    /** @var list<array{string, int}>|null */
    private static ?array $trusted_proxies = NULL;

    /** @var list<string> */
    private static array $ip_header_keys = [];

    // $_SERVER keys of the headers used when trusted proxies are not set, in order of priority

    private const DEFAULT_IP_KEYS = [
        'HTTP_CLIENT_IP',
        'HTTP_X_FORWARDED_FOR',
        'HTTP_X_FORWARDED',
        'HTTP_X_CLUSTER_CLIENT_IP',
        'HTTP_FORWARDED_FOR',
        'HTTP_FORWARDED',
    ];

    // Binary prefix of IPv4-mapped IPv6 addresses

    private const MAPPED_PREFIX = "\0\0\0\0\0\0\0\0\0\0\xff\xff";

    // Maximum number of addresses evaluated in a forwarded chain

    private const MAX_FORWARDED_HOPS = 10;

    /**
     * Set the proxies whose forwarded headers are trusted by getIp and isHttps.
     *
     * Until this is called, forwarded headers are trusted from any client, allowing the IP and protocol to be spoofed.
     * Use an empty array if the application is not behind a proxy, so forwarded headers are never used.
     *
     * Only include headers which are set or appended to by your proxy.
     * The proxy must also set or overwrite X-Forwarded-Proto, which is used by isHttps.
     *
     * @param array<string>|null $trusted_proxies (Exact IPs or CIDR ranges, IPv4 or IPv6. NULL restores the default behavior)
     * @param array<string> $ip_headers (Headers used to detect the client IP, in order of priority)
     * @return void
     * @throws InvalidArgumentException (If a trusted proxy is not a valid IP address or CIDR range)
     */
    public static function setTrustedProxies(?array $trusted_proxies, array $ip_headers = ['X-Forwarded-For']): void
    {

        $ranges = NULL;

        if (NULL !== $trusted_proxies) {

            $ranges = [];

            foreach ($trusted_proxies as $proxy) {

                $range = self::parseRange($proxy);

                if (NULL === $range) {
                    throw new InvalidArgumentException('Invalid trusted proxy: ' . $proxy);
                }

                $ranges[] = $range;

            }

        }

        $keys = [];

        foreach ($ip_headers as $header) {

            $header = strtoupper(str_replace('-', '_', trim($header)));

            $keys[] = str_starts_with($header, 'HTTP_') ? $header : 'HTTP_' . $header;

        }

        self::$trusted_proxies = $ranges;
        self::$ip_header_keys = $keys;
        self::$ip_key = NULL; // Clear cached IP
        self::$request_parts_key = NULL; // Clear cached request parts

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
    private static function isTrustedProxy(string $ip): bool
    {

        foreach (self::$trusted_proxies ?? [] as $range) {

            if (self::ipInRange($ip, $range)) {
                return true;
            }

        }

        return false;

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
     * Returns the normalized REMOTE_ADDR, or NULL if invalid.
     *
     * @return string|null
     */
    private static function getRemoteAddr(): ?string
    {

        $remote = self::getServerParams()['REMOTE_ADDR'] ?? NULL;

        return is_string($remote) ? self::normalizeIp($remote) : NULL;

    }

    /**
     * Is the direct connection from a trusted proxy.
     *
     * @return bool
     */
    private static function isFromTrustedProxy(): bool
    {

        $remote = self::getRemoteAddr();

        return NULL !== $remote && self::isTrustedProxy($remote);

    }

    /**
     * Returns the "for" value of each Forwarded header element.
     *
     * @param list<array<string, string>> $elements
     * @return list<string>
     */
    private static function getForwardedChain(array $elements): array
    {

        return array_map(function (array $element): string {
            return $element['for'] ?? '';
        }, $elements);

    }

    /**
     * Walks a forwarded address chain from the right, skipping trusted proxies,
     * and returns the index of the client's hop, or NULL if every evaluated address is trusted.
     *
     * The walk stops at the first address which is not trusted, even if it is invalid (e.g. "unknown"),
     * as the client controls every address to its left.
     *
     * @param list<string> $chain
     * @return int|null
     */
    private static function findClientHop(array $chain): ?int
    {

        $min = max(0, count($chain) - self::MAX_FORWARDED_HOPS);

        for ($i = count($chain) - 1; $i >= $min; $i--) {

            $ip = self::normalizeIp($chain[$i]);

            if (NULL === $ip || !self::isTrustedProxy($ip)) {
                return $i;
            }

        }

        return NULL;

    }

    /**
     * Resolves the client IP using trusted proxies, or NULL if none detected.
     *
     * @return string|null
     */
    private static function resolveTrustedIp(): ?string
    {

        if (self::isFromTrustedProxy()) {

            $server = self::getServerParams();

            foreach (self::$ip_header_keys as $key) {

                $value = $server[$key] ?? NULL;

                if (!is_string($value)) {
                    continue;
                }

                $chain = $key === 'HTTP_FORWARDED'
                    ? self::getForwardedChain(self::parseForwarded($value))
                    : explode(',', $value);

                $index = self::findClientHop($chain);
                $ip = NULL === $index ? NULL : self::normalizeIp($chain[$index]);

                if (NULL !== $ip) {
                    return $ip;
                }

            }

        }

        return self::getRemoteAddr();

    }

    /**
     * Returns the client's protocol from the Forwarded header (if enabled in setTrustedProxies)
     * or X-Forwarded-Proto, or NULL if none exists.
     *
     * When there are multiple values, the one from the same hop as the client's address is used,
     * so values prepended by the client are ignored.
     * For X-Forwarded-Proto, the hop is located using X-Forwarded-For.
     *
     * This must only be used when the connection is from a trusted proxy.
     *
     * @return string|null
     */
    private static function getForwardedProto(): ?string
    {

        $server = self::getServerParams();
        $forwarded = $server['HTTP_FORWARDED'] ?? NULL;

        if (is_string($forwarded) && in_array('HTTP_FORWARDED', self::$ip_header_keys, true)) {

            $elements = self::parseForwarded($forwarded);

            // When every address is trusted, use the furthest evaluated

            $index = self::findClientHop(self::getForwardedChain($elements))
                ?? max(0, count($elements) - self::MAX_FORWARDED_HOPS);

            $proto = $elements[$index]['proto'] ?? '';

            if ('' !== $proto) {
                return $proto;
            }

        }

        $protos = $server['HTTP_X_FORWARDED_PROTO'] ?? NULL;

        if (!is_string($protos)) {
            return NULL;
        }

        $protos = explode(',', $protos);

        // Number of trusted hops to the right of the client in X-Forwarded-For

        $offset = 0;
        $for = $server['HTTP_X_FORWARDED_FOR'] ?? NULL;

        if (is_string($for)) {
            $chain = explode(',', $for);
            $index = self::findClientHop($chain) ?? max(0, count($chain) - self::MAX_FORWARDED_HOPS);
            $offset = count($chain) - 1 - $index;
        }

        return trim($protos[max(0, count($protos) - 1 - $offset)]);

    }

    /*
     * Cached client IP, reused only while every $_SERVER value read by resolveIp is unchanged.
     * This keeps results correct when the superglobals change (tests, long-running worker processes).
     * When resolveIp or resolveTrustedIp reads a new value, add it to the key in getIp.
     */

    /** @var array<mixed>|null */
    private static ?array $ip_key = NULL;

    private static ?string $ip = NULL;

    /**
     * Returns the most probable IP of client with optional default value.
     *
     * Unless setTrustedProxies has been called, the IP can be spoofed by the client
     * and must not be used for security decisions.
     *
     * @param string $default (Default IP address to return if none detected)
     * @return string
     */
    public static function getIp(string $default = ''): string
    {

        $server = self::getServerParams();

        $key = [$server['REMOTE_ADDR'] ?? NULL];

        foreach (NULL === self::$trusted_proxies ? self::DEFAULT_IP_KEYS : self::$ip_header_keys as $name) {
            $key[] = $server[$name] ?? NULL;
        }

        if ($key !== self::$ip_key) {
            self::$ip_key = $key;

            $ip = NULL === self::$trusted_proxies ? self::resolveIp() : self::resolveTrustedIp();

            self::$ip = $ip === '::1' ? 'localhost' : $ip; // Localhost will return ::1

        }

        return self::$ip ?? $default;

    }

    /**
     * Resolves the client IP when trusted proxies are not set, or NULL if none detected.
     *
     * @return string|null
     */
    private static function resolveIp(): ?string
    {

        $server = self::getServerParams();

        foreach ([...self::DEFAULT_IP_KEYS, 'REMOTE_ADDR'] as $key) {

            if (isset($server[$key]) && is_string($server[$key])) {

                foreach (explode(',', $server[$key]) as $ip) {

                    $ip = trim($ip);

                    if (filter_var($ip, FILTER_VALIDATE_IP)) {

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

        if (strlen($bin) === 16 && str_starts_with($bin, self::MAPPED_PREFIX)) { // IPv4-mapped IPv6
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
     * Unless setTrustedProxies has been called, this can be spoofed by the client
     * and must not be used for security decisions.
     *
     * @return bool
     */
    public static function isHttps(): bool
    {

        $https = self::getServer('HTTPS');

        if (is_string($https) && '' !== $https && strtolower($https) !== 'off') {
            return true;
        }

        if (NULL === self::$trusted_proxies) {
            return self::getServer('SERVER_PORT') == 443
                || self::getServer('HTTP_X_FORWARDED_PROTO') == 'https';
        }

        // SERVER_PORT is not used, as some servers take it from the client's Host header

        return self::isFromTrustedProxy() && strtolower(self::getForwardedProto() ?? '') === 'https';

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
            $server['HTTP_X_FORWARDED_FOR'] ?? NULL, // isHttps
            $server['HTTP_FORWARDED'] ?? NULL, // isHttps
            $server['REMOTE_ADDR'] ?? NULL, // isHttps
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
