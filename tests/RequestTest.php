<?php

namespace Bayfront\HttpRequest\Tests;

use Bayfront\HttpRequest\Request;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class RequestTest extends TestCase
{

    /** @var array<mixed> */
    private array $server;

    protected function setUp(): void
    {

        $this->server = $_SERVER;

        $_SERVER = [];
        $_GET = [];
        $_POST = [];
        $_COOKIE = [];
        $_FILES = [];

    }

    protected function tearDown(): void
    {

        $_SERVER = $this->server;
        $_GET = [];
        $_POST = [];
        $_COOKIE = [];
        $_FILES = [];

        Request::setTrustedProxies(NULL);

    }

    /*
     * Request methods
     */

    public function testIsValidMethod(): void
    {
        $this->assertTrue(Request::isValidMethod('get'));
        $this->assertTrue(Request::isValidMethod('PATCH'));
        $this->assertFalse(Request::isValidMethod('PROPFIND'));
        $this->assertFalse(Request::isValidMethod(''));
    }

    public function testValidateMethod(): void
    {
        $this->assertSame('POST', Request::validateMethod('post'));
        $this->assertSame('GET', Request::validateMethod('PROPFIND'));
    }

    /**
     * @param array<mixed> $server
     * @return string
     */
    private function methodFrom(array $server): string
    {
        $_SERVER = $server;
        return Request::getMethod();
    }

    public function testGetMethod(): void
    {

        $this->assertSame('GET', $this->methodFrom([]));
        $this->assertSame('DELETE', $this->methodFrom(['REQUEST_METHOD' => 'delete']));
        $this->assertTrue(Request::isDelete());
        $this->assertFalse(Request::isGet());
        $this->assertSame('GET', $this->methodFrom(['REQUEST_METHOD' => 'PROPFIND']));
        $this->assertSame('GET', $this->methodFrom(['REQUEST_METHOD' => ['POST']]));

    }

    /*
     * Data types
     */

    public function testQuery(): void
    {

        $_GET = ['a' => ['b' => 'c'], 'empty' => ''];

        $this->assertSame($_GET, Request::getQuery());
        $this->assertSame($_GET, Request::getQueryParams());
        $this->assertSame('c', Request::getQuery('a.b'));
        $this->assertSame('default', Request::getQuery('missing', 'default'));
        $this->assertTrue(Request::hasQuery('a.b'));
        $this->assertFalse(Request::hasQuery('empty'));
        $this->assertFalse(Request::hasQuery('missing'));

    }

    public function testParamsArrays(): void
    {

        $_POST = ['p' => '1'];
        $_COOKIE = ['c' => '2'];
        $_SERVER = ['s' => '3'];
        $_FILES = ['f' => ['name' => 'file.txt']];

        $this->assertSame($_POST, Request::getPostParams());
        $this->assertSame($_POST, Request::getPost());
        $this->assertSame($_COOKIE, Request::getCookieParams());
        $this->assertSame($_COOKIE, Request::getCookie());
        $this->assertSame($_SERVER, Request::getServerParams());
        $this->assertSame($_SERVER, Request::getServer());
        $this->assertSame($_FILES, Request::getUploadedFiles());
        $this->assertSame($_FILES, Request::getFile());

    }

    public function testUploadedFile(): void
    {

        $_FILES = ['f' => ['name' => 'file.txt', 'error' => 0]];

        $this->assertSame('file.txt', Request::getUploadedFile('f.name'));
        $this->assertSame('default', Request::getUploadedFile('missing', 'default'));
        $this->assertTrue(Request::hasUploadedFile('f'));
        $this->assertTrue(Request::hasUploadedFile('f.error')); // 0 is not NULL
        $this->assertFalse(Request::hasFile('f.error')); // Existing behavior is unchanged
        $this->assertFalse(Request::hasUploadedFile('missing'));

    }

    public function testHeadersBuiltFromServer(): void
    {

        if (function_exists('getallheaders')) {
            $this->markTestSkipped('getallheaders() is available');
        }

        $_SERVER = [
            'HTTP_USER_AGENT' => 'UA',
            'HTTP_X_CUSTOM_HEADER' => 'custom',
            'CONTENT_TYPE' => 'application/json',
            'REMOTE_ADDR' => '1.1.1.1',
        ];

        $this->assertSame([
            'User-Agent' => 'UA',
            'X-Custom-Header' => 'custom',
            'Content-Type' => 'application/json',
        ], Request::getHeaders());

        $this->assertSame(Request::getHeaders(), Request::getHeader());
        $this->assertSame('custom', Request::getHeader('X-Custom-Header'));
        $this->assertSame('custom', Request::getHeader('x-custom-header'));
        $this->assertTrue(Request::hasHeader('user-agent'));
        $this->assertSame('default', Request::getHeader('Missing', 'default'));
        $this->assertFalse(Request::hasHeader('Missing'));

    }

    public function testHeaderLookupMatchesHeadersArray(): void
    {

        if (function_exists('getallheaders')) {
            $this->markTestSkipped('getallheaders() is available');
        }

        $_SERVER = [
            'HTTP_USER_AGENT' => 'UA',
            'HTTP_X_CUSTOM_HEADER' => 'custom',
            'CONTENT_TYPE' => 'application/json',
            'CONTENT_LENGTH' => '10',
            'REMOTE_ADDR' => '1.1.1.1',
        ];

        $headers = Request::getHeaders();

        $keys = ['User-Agent', 'user-agent', 'USER-AGENT', 'X-Custom-Header', 'x-custom-header', 'Content-Type',
            'content-type', 'Content-Length', 'Remote-Addr', 'User_Agent', 'user.agent', 'Missing', ''];

        foreach ($keys as $key) {

            $expected = 'default';

            foreach ($headers as $name => $value) {
                if (strcasecmp((string)$name, $key) === 0) {
                    $expected = $value;
                }
            }

            $this->assertSame($expected, Request::getHeader($key, 'default'), $key);

        }

    }

    public function testBody(): void
    {
        $this->assertSame('', Request::getBody());
        $this->assertFalse(Request::hasBody());
        $this->assertNull(Request::getJson());
    }

    /*
     * Specific values
     */

    public function testUserAgentAndReferer(): void
    {

        $this->assertNull(Request::getUserAgent());
        $this->assertNull(Request::getReferer());

        $_SERVER['HTTP_USER_AGENT'] = 'UA';
        $_SERVER['HTTP_REFERER'] = 'https://example.com';

        $this->assertSame('UA', Request::getUserAgent());
        $this->assertSame('https://example.com', Request::getReferer());

    }

    public function testGetHost(): void
    {

        $this->assertSame('', Request::getHost());

        $_SERVER['SERVER_NAME'] = 'server.example.com';

        $this->assertSame('server.example.com', Request::getHost());

        $_SERVER['HTTP_HOST'] = 'Example.com:8080';

        $this->assertSame('Example.com:8080', Request::getHost());

        $_SERVER['HTTP_HOST'] = '[::1]:8080';

        $this->assertSame('[::1]:8080', Request::getHost());

        foreach (['evil.com/path', 'evil.com?x', 'a b', 'evil.com:port', '<script>'] as $host) {
            $_SERVER['HTTP_HOST'] = $host;
            $this->assertSame('', Request::getHost(), $host);
        }

    }

    public function testGetIp(): void
    {

        $this->assertSame('default', Request::getIp('default'));

        $_SERVER['REMOTE_ADDR'] = '1.1.1.1';

        $this->assertSame('1.1.1.1', Request::getIp());

        $_SERVER['HTTP_X_FORWARDED_FOR'] = 'unknown, 2.2.2.2, 3.3.3.3';

        $this->assertSame('2.2.2.2', Request::getIp());

        $_SERVER['HTTP_X_FORWARDED_FOR'] = ['2.2.2.2'];

        $this->assertSame('1.1.1.1', Request::getIp());

        $_SERVER['REMOTE_ADDR'] = '::1';

        $this->assertSame('localhost', Request::getIp());

    }

    /**
     * @param array<mixed> $server
     * @param array<mixed> $get
     * @return string
     */
    private function urlFrom(array $server, array $get = []): string
    {
        $_SERVER = $server;
        $_GET = $get;
        return Request::getUrl(true);
    }

    public function testCachedRequestPartsFollowInputChanges(): void
    {

        $server = ['HTTP_HOST' => 'example.com', 'REQUEST_URI' => '/a'];

        $this->assertSame('http://example.com/a', $this->urlFrom($server));
        $this->assertSame('http://example.com/a', Request::getUrl(true)); // Cached

        $this->assertSame('https://example.com/a', $this->urlFrom($server + ['HTTPS' => 'on']));
        $this->assertSame('https://example.com/a', $this->urlFrom($server + ['SERVER_PORT' => '443']));
        $this->assertSame('https://example.com/a', $this->urlFrom($server + ['HTTP_X_FORWARDED_PROTO' => 'https']));
        $this->assertSame('http://other.com/a', $this->urlFrom(['HTTP_HOST' => 'other.com'] + $server));
        $this->assertSame('http://server.com/a', $this->urlFrom(['SERVER_NAME' => 'server.com', 'REQUEST_URI' => '/a']));
        $this->assertSame('http://example.com/b', $this->urlFrom(['REQUEST_URI' => '/b'] + $server));
        $this->assertSame('http://example.com/a?x=1', $this->urlFrom($server, ['x' => '1']));
        $this->assertSame('http://example.com/a?x=2', $this->urlFrom($server, ['x' => '2']));

        $_SERVER['REQUEST_METHOD'] = 'PUT';

        $this->assertSame('PUT', Request::getRequestPart(Request::PART_METHOD));

    }

    /**
     * @param array<mixed> $server
     * @return string
     */
    private function ipFrom(array $server): string
    {
        $_SERVER = $server;
        return Request::getIp('none');
    }

    public function testCachedIpFollowsInputChanges(): void
    {

        $this->assertSame('none', $this->ipFrom([]));
        $this->assertSame('1.1.1.1', $this->ipFrom(['REMOTE_ADDR' => '1.1.1.1']));
        $this->assertSame('1.1.1.1', Request::getIp()); // Cached

        $keys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED'];

        foreach ($keys as $i => $key) {
            $ip = '2.2.2.' . $i;
            $this->assertSame($ip, $this->ipFrom([$key => $ip, 'REMOTE_ADDR' => '1.1.1.1']), $key);
        }

        $this->assertSame('none', $this->ipFrom([]));
        $this->assertSame('other', Request::getIp('other')); // Default is not cached

    }

    public function testTrustedProxiesEmpty(): void
    {

        $server = ['HTTP_CLIENT_IP' => '127.0.0.1', 'HTTP_X_FORWARDED_FOR' => '2.2.2.2', 'REMOTE_ADDR' => '1.1.1.1'];

        $this->assertSame('127.0.0.1', $this->ipFrom($server)); // Not set

        Request::setTrustedProxies([]);

        $this->assertSame('1.1.1.1', $this->ipFrom($server)); // Cached IP is cleared
        $this->assertFalse(Request::isLocalhost());
        $this->assertSame('localhost', $this->ipFrom(['REMOTE_ADDR' => '::1']));
        $this->assertSame('none', $this->ipFrom(['HTTP_X_FORWARDED_FOR' => '2.2.2.2']));

        Request::setTrustedProxies(NULL);

        $this->assertSame('127.0.0.1', $this->ipFrom($server)); // Default behavior restored

    }

    public function testTrustedProxies(): void
    {

        Request::setTrustedProxies(['10.0.0.0/9', '192.0.2.1', '2001:db8::/33']);

        $chains = [
            '2.2.2.2' => '2.2.2.2',
            '6.6.6.6, 2.2.2.2' => '2.2.2.2', // Spoofed by client
            '6.6.6.6, 2.2.2.2, 192.0.2.1, 10.127.0.1' => '2.2.2.2',
            '2.2.2.2, 10.128.0.1' => '10.128.0.1', // Outside of range
            '2.2.2.2:4711' => '2.2.2.2',
            '[2001:db9::1]:4711, 2001:db8::1' => '2001:db9::1',
            '2.2.2.2, 2001:db8:8000::1' => '2001:db8:8000::1', // Outside of range
            '::ffff:2.2.2.2' => '2.2.2.2',
            '6.6.6.6, unknown' => '10.0.0.1',
            '10.0.0.3, 10.0.0.2' => '10.0.0.1', // All trusted
            '' => '10.0.0.1',
            '2.2.2.2' . str_repeat(', 10.0.0.2', 9) => '2.2.2.2',
            '2.2.2.2' . str_repeat(', 10.0.0.2', 10) => '10.0.0.1', // Too many hops
        ];

        foreach ($chains as $chain => $ip) {
            $this->assertSame($ip, $this->ipFrom(['HTTP_X_FORWARDED_FOR' => $chain, 'REMOTE_ADDR' => '10.0.0.1']), $chain);
        }

        // Not from a trusted proxy

        $this->assertSame('1.1.1.1', $this->ipFrom(['HTTP_X_FORWARDED_FOR' => '2.2.2.2', 'REMOTE_ADDR' => '1.1.1.1']));

        // Header not enabled, or not a string

        $this->assertSame('10.0.0.1', $this->ipFrom(['HTTP_CLIENT_IP' => '2.2.2.2', 'REMOTE_ADDR' => '10.0.0.1']));
        $this->assertSame('10.0.0.1', $this->ipFrom(['HTTP_X_FORWARDED_FOR' => ['2.2.2.2'], 'REMOTE_ADDR' => '10.0.0.1']));

    }

    public function testTrustedProxiesHeaders(): void
    {

        Request::setTrustedProxies(['10.0.0.0/8'], ['Forwarded', 'HTTP_CF_CONNECTING_IP']);

        $server = ['REMOTE_ADDR' => '10.0.0.1'];

        $forwarded = [
            'for=2.2.2.2;proto=https' => '2.2.2.2',
            'for=6.6.6.6, proto=https;For="2.2.2.2:4711", for=10.0.0.2' => '2.2.2.2',
            'for="[2001:db8::1]:4711"' => '2001:db8::1',
            'for=6.6.6.6, for=_hidden' => '10.0.0.1',
            'for=6.6.6.6, proto=https' => '10.0.0.1',
        ];

        foreach ($forwarded as $header => $ip) {
            $this->assertSame($ip, $this->ipFrom($server + ['HTTP_FORWARDED' => $header]), $header);
        }

        $this->assertSame('3.3.3.3', $this->ipFrom($server + ['HTTP_CF_CONNECTING_IP' => '3.3.3.3']));
        $this->assertSame('4.4.4.4', $this->ipFrom($server + ['HTTP_CF_CONNECTING_IP' => '4.4.4.4'])); // Not cached
        $this->assertSame('3.3.3.3', $this->ipFrom($server + ['HTTP_FORWARDED' => 'for=unknown', 'HTTP_CF_CONNECTING_IP' => '3.3.3.3']));

    }

    /**
     * @param array<mixed> $server
     * @return bool
     */
    private function httpsFrom(array $server): bool
    {

        $_SERVER = $server;

        $https = Request::isHttps();

        // Cached request parts must always agree

        $this->assertSame($https ? 'https://' : 'http://', Request::getRequestPart(Request::PART_PROTOCOL));

        return $https;

    }

    public function testTrustedProxiesEmptyIsHttps(): void
    {

        $server = ['HTTP_X_FORWARDED_PROTO' => 'https', 'REMOTE_ADDR' => '1.1.1.1'];

        $this->assertTrue($this->httpsFrom($server)); // Not set

        Request::setTrustedProxies([]);

        $this->assertFalse($this->httpsFrom($server)); // Cached request parts are cleared
        $this->assertFalse($this->httpsFrom(['SERVER_PORT' => '443']));
        $this->assertFalse($this->httpsFrom(['HTTPS' => 'off']));
        $this->assertTrue($this->httpsFrom(['HTTPS' => 'on']));

        Request::setTrustedProxies(NULL);

        $this->assertTrue($this->httpsFrom($server)); // Default behavior restored

    }

    public function testTrustedProxiesIsHttps(): void
    {

        Request::setTrustedProxies(['10.0.0.0/8']);

        $proto = ['HTTP_X_FORWARDED_PROTO' => 'https'];
        $server = ['REMOTE_ADDR' => '10.0.0.1'];

        $this->assertFalse($this->httpsFrom($server));
        $this->assertTrue($this->httpsFrom($server + $proto));
        $this->assertFalse($this->httpsFrom(['REMOTE_ADDR' => '1.1.1.1'] + $proto)); // Not from a trusted proxy
        $this->assertFalse($this->httpsFrom($proto));
        $this->assertTrue($this->httpsFrom($server + ['HTTP_X_FORWARDED_PROTO' => 'HTTPS']));
        $this->assertFalse($this->httpsFrom($server + ['HTTP_X_FORWARDED_PROTO' => 'http']));
        $this->assertFalse($this->httpsFrom($server + ['HTTP_X_FORWARDED_PROTO' => ['https']]));
        $this->assertFalse($this->httpsFrom($server + ['HTTP_FORWARDED' => 'for=2.2.2.2;proto=https'])); // Not enabled

        // Multiple values use the same hop as the client

        $server['HTTP_X_FORWARDED_FOR'] = '2.2.2.2, 10.0.0.2';

        $this->assertTrue($this->httpsFrom($server + ['HTTP_X_FORWARDED_PROTO' => 'https, http']));
        $this->assertFalse($this->httpsFrom($server + ['HTTP_X_FORWARDED_PROTO' => 'http, https']));
        $this->assertFalse($this->httpsFrom($server + ['HTTP_X_FORWARDED_PROTO' => 'https, http, http'])); // Spoofed by client
        $this->assertTrue($this->httpsFrom($server + $proto));

        // Only X-Forwarded-For differs

        $server['HTTP_X_FORWARDED_FOR'] = '6.6.6.6, 2.2.2.2';

        $this->assertFalse($this->httpsFrom($server + ['HTTP_X_FORWARDED_PROTO' => 'https, http']));

    }

    public function testTrustedProxiesForwardedIsHttps(): void
    {

        Request::setTrustedProxies(['10.0.0.0/8'], ['Forwarded']);

        $server = ['REMOTE_ADDR' => '10.0.0.1'];

        $forwarded = [
            'for=2.2.2.2;proto=https' => true,
            'for=2.2.2.2;proto=http' => false,
            'for=2.2.2.2;proto="HTTPS", for=10.0.0.2;proto=http' => true,
            'for=6.6.6.6;proto=https, for=2.2.2.2;proto=http' => false, // Spoofed by client
            'for=10.0.0.3;proto=https, for=10.0.0.2;proto=http' => true, // All trusted
            'for=2.2.2.2' => false,
            '' => false,
        ];

        foreach ($forwarded as $header => $https) {
            $this->assertSame($https, $this->httpsFrom($server + ['HTTP_FORWARDED' => $header]), $header);
        }

        $proto = ['HTTP_X_FORWARDED_PROTO' => 'https'];

        $this->assertTrue($this->httpsFrom($server + $proto + ['HTTP_FORWARDED' => 'for=2.2.2.2'])); // Fallback
        $this->assertFalse($this->httpsFrom($server + $proto + ['HTTP_FORWARDED' => 'for=2.2.2.2;proto=http']));

    }

    public function testTrustedProxiesInvalid(): void
    {

        Request::setTrustedProxies([]);

        foreach (['', '*', 'example.com', '10.0.0.0/33', '10.0.0.0/', '10.0.0.0/-1', '::1/129'] as $proxy) {

            try {
                Request::setTrustedProxies([$proxy]);
                $this->fail('No exception thrown for: ' . $proxy);
            } catch (InvalidArgumentException $e) {
                $this->assertSame('Invalid trusted proxy: ' . $proxy, $e->getMessage());
            }

        }

        // Previous settings are kept

        $this->assertSame('1.1.1.1', $this->ipFrom(['HTTP_CLIENT_IP' => '2.2.2.2', 'REMOTE_ADDR' => '1.1.1.1']));

    }

    public function testIsLocalhost(): void
    {

        foreach (['localhost', '127.0.0.1', '127.1.2.3', '::1', '[::1]:8080', '::ffff:127.0.0.1'] as $ip) {
            $this->assertTrue(Request::isLocalhost($ip), $ip);
        }

        foreach (['', '1.1.1.1', '128.0.0.1', '::2', 'not-an-ip'] as $ip) {
            $this->assertFalse(Request::isLocalhost($ip), $ip);
        }

        $this->assertFalse(Request::isLocalhost());

        $_SERVER['REMOTE_ADDR'] = '::1';

        $this->assertTrue(Request::isLocalhost());

    }

    public function testIsCli(): void
    {
        $this->assertTrue(Request::isCli());
    }

    public function testJsonHeaders(): void
    {

        if (function_exists('getallheaders')) {
            $this->markTestSkipped('getallheaders() is available');
        }

        $this->assertFalse(Request::isJson());
        $this->assertFalse(Request::wantsJson());

        $_SERVER['CONTENT_TYPE'] = 'application/json; charset=utf-8';
        $_SERVER['HTTP_ACCEPT'] = 'application/vnd.api+json';

        $this->assertTrue(Request::isJson());
        $this->assertTrue(Request::wantsJson());

    }

    public function testIsHttps(): void
    {

        $this->assertFalse(Request::isHttps());

        foreach (['on', 'ON', '1'] as $value) {
            $_SERVER['HTTPS'] = $value;
            $this->assertTrue(Request::isHttps(), $value);
        }

        foreach (['off', 'OFF', ''] as $value) {
            $_SERVER['HTTPS'] = $value;
            $this->assertFalse(Request::isHttps(), $value);
        }

        $_SERVER['SERVER_PORT'] = '443';

        $this->assertTrue(Request::isHttps());

        unset($_SERVER['SERVER_PORT']);

        $_SERVER['HTTP_X_FORWARDED_PROTO'] = 'https';

        $this->assertTrue(Request::isHttps());

    }

    public function testRequestParts(): void
    {

        $_SERVER = [
            'REQUEST_METHOD' => 'POST',
            'HTTPS' => 'on',
            'HTTP_HOST' => 'example.com',
            'REQUEST_URI' => '/path/to?a=1',
        ];

        $_GET = ['a' => '1'];

        $expected = [
            Request::PART_METHOD => 'POST',
            Request::PART_PROTOCOL => 'https://',
            Request::PART_HOST => 'example.com',
            Request::PART_PATH => '/path/to',
            Request::PART_QUERY_STRING => 'a=1',
            Request::PART_QUERY => ['a' => '1'],
            Request::PART_URL => 'https://example.com/path/to',
            Request::PART_FULL_URL => 'https://example.com/path/to?a=1',
        ];

        $this->assertSame($expected, Request::getRequestParts());
        $this->assertSame($expected, Request::getRequest());
        $this->assertSame($expected, Request::getRequest('invalid'));
        $this->assertSame('/path/to', Request::getRequest(Request::PART_PATH));
        $this->assertSame('1', Request::getRequest('query.a'));
        $this->assertSame('/path/to', Request::getRequestPart(Request::PART_PATH));
        $this->assertSame(['a' => '1'], Request::getRequestPart(Request::PART_QUERY));
        $this->assertSame('', Request::getRequestPart('invalid'));
        $this->assertSame('https://example.com/path/to', Request::getUrl());
        $this->assertSame('https://example.com/path/to?a=1', Request::getUrl(true));

    }

    public function testRequestPartsWithoutQuery(): void
    {

        $_SERVER = ['HTTP_HOST' => 'example.com', 'REQUEST_URI' => '/'];

        $this->assertSame('', Request::getRequest(Request::PART_QUERY_STRING));
        $this->assertSame([], Request::getRequest(Request::PART_QUERY));
        $this->assertSame('http://example.com/', Request::getUrl(true));

    }

}
