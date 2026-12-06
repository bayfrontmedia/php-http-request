<?php

declare(strict_types=1);

namespace Bayfront\HttpRequest\Tests;

use Bayfront\HttpRequest\Request;
use InvalidArgumentException;
use JsonException;
use PHPUnit\Framework\TestCase;

class RequestTest extends TestCase
{

    /**
     * @param array<string, mixed> $server
     * @param array{trusted_proxies?: array<string>, allowed_hosts?: array<string>, ip_headers?: array<string>, ignore_private_ips?: bool} $options
     * @param array<string, mixed>|null $headers
     * @param string|null $body
     * @param array<string, mixed> $get
     * @return Request
     */
    private function request(array $server = [], array $options = [], ?array $headers = NULL, ?string $body = NULL, array $get = []): Request
    {
        return new Request(
            trusted_proxies: $options['trusted_proxies'] ?? [],
            allowed_hosts: $options['allowed_hosts'] ?? [],
            ip_headers: $options['ip_headers'] ?? ['X-Forwarded-For'],
            ignore_private_ips: $options['ignore_private_ips'] ?? false,
            server: $server,
            get: $get,
            post: [],
            cookie: [],
            files: [],
            body: $body ?? '',
            headers: $headers
        );
    }

    /*
     * Construction
     */

    public function testInvalidTrustedProxiesThrow(): void
    {
        foreach (['10.0.0.0/abc', '10.0.0.1/', '10.0.0.0/33', 'not-an-ip', '::1/129'] as $proxy) {

            try {
                $this->request(options: ['trusted_proxies' => [$proxy]]);
                $this->fail('Expected exception for ' . $proxy);
            } catch (InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }

        }
    }

    public function testHeadersBuiltFromServer(): void
    {
        $request = $this->request(['HTTP_USER_AGENT' => 'UA', 'CONTENT_TYPE' => 'text/plain', 'REMOTE_ADDR' => '1.1.1.1']);

        $this->assertSame(['user-agent' => 'UA', 'content-type' => 'text/plain'], $request->getHeaders());
        $this->assertSame('UA', $request->getUserAgent());
        $this->assertSame('text/plain', $request->getHeader('Content-Type'));
        $this->assertTrue($request->hasHeader('CONTENT-TYPE'));
        $this->assertFalse($request->hasHeader('Referer'));
    }

    public function testUserAgentAndRefererDefaults(): void
    {
        $request = $this->request(['HTTP_USER_AGENT' => 'UA', 'HTTP_REFERER' => 'https://example.com']);

        $this->assertSame('UA', $request->getUserAgent('default'));
        $this->assertSame('https://example.com', $request->getReferer('default'));

        $request = $this->request();

        $this->assertSame('', $request->getUserAgent());
        $this->assertSame('', $request->getReferer());
        $this->assertSame('unknown', $request->getUserAgent('unknown'));
        $this->assertSame('none', $request->getReferer('none'));
    }

    public function testHeaderLookupDoesNotUseDotNotation(): void
    {
        $request = $this->request(headers: ['x' => ['y' => 'z']]);

        $this->assertNull($request->getHeader('x.y'));
    }

    /*
     * Methods
     */

    public function testMethods(): void
    {
        $this->assertSame('GET', $this->request()->getMethod());
        $this->assertTrue($this->request(['REQUEST_METHOD' => 'post'])->isPost());
        $this->assertSame('PROPFIND', $this->request(['REQUEST_METHOD' => 'PROPFIND'])->getMethod());
        $this->assertSame('GET', $this->request(['REQUEST_METHOD' => 'BAD METHOD'])->getMethod());
        $this->assertTrue(Request::isValidMethod('patch'));
        $this->assertTrue(Request::isValidMethod(Request::METHOD_TRACE));
        $this->assertFalse(Request::isValidMethod('PROPFIND'));
        $this->assertFalse(Request::isValidMethod(''));
    }

    /*
     * Data
     */

    public function testJson(): void
    {
        $this->assertSame(['a' => 1], $this->request(body: '{"a":1}')->getJson());
        $this->assertNull($this->request(body: '{bad')->getJson());
        $this->assertNull($this->request()->getJson());

        $this->expectException(JsonException::class);
        $this->request(body: '{bad')->getJson(throw: true);
    }

    public function testIsJsonAndWantsJson(): void
    {
        $this->assertTrue($this->request(headers: ['Content-Type' => 'application/json; charset=utf-8'])->isJson());
        $this->assertTrue($this->request(headers: ['Content-Type' => 'application/problem+json'])->isJson());
        $this->assertTrue($this->request(headers: ['Content-Type' => ['application/json']])->isJson());
        $this->assertFalse($this->request(headers: ['Content-Type' => 'application/jsonp'])->isJson());
        $this->assertFalse($this->request()->isJson());

        $this->assertTrue($this->request(headers: ['Accept' => 'text/html, application/json;q=0.9'])->wantsJson());
        $this->assertFalse($this->request(headers: ['Accept' => 'application/json;q=0'])->wantsJson());
        $this->assertFalse($this->request(headers: ['Accept' => '*/*'])->wantsJson());
    }

    /*
     * IP addresses
     */

    public function testIpWithoutTrustedProxyIgnoresForwardedHeaders(): void
    {
        $request = $this->request(['REMOTE_ADDR' => '8.8.8.8', 'HTTP_X_FORWARDED_FOR' => '1.2.3.4']);

        $this->assertSame('8.8.8.8', $request->getIp());
    }

    public function testIpFromTrustedProxy(): void
    {
        $request = $this->request(
            ['REMOTE_ADDR' => '10.0.0.2', 'HTTP_X_FORWARDED_FOR' => '9.9.9.9, 1.2.3.4, 10.0.0.1'],
            ['trusted_proxies' => ['10.0.0.0/8']]
        );

        $this->assertSame('1.2.3.4', $request->getIp());
    }

    public function testIpNormalization(): void
    {
        $this->assertSame('1.2.3.4', $this->request(['REMOTE_ADDR' => '::ffff:1.2.3.4'])->getIp());
        $this->assertSame('2001:db8::1', $this->request(['REMOTE_ADDR' => '[2001:db8::1]:443'])->getIp());
        $this->assertSame('default', $this->request(['REMOTE_ADDR' => 'bad'])->getIp('default'));
    }

    public function testIpv4MappedTrustedProxy(): void
    {
        $request = $this->request(
            ['REMOTE_ADDR' => '10.0.0.1', 'HTTP_X_FORWARDED_FOR' => '1.2.3.4'],
            ['trusted_proxies' => ['::ffff:10.0.0.1']]
        );

        $this->assertSame('1.2.3.4', $request->getIp());
    }

    public function testInvalidHopStopsWalk(): void
    {
        $request = $this->request(
            ['REMOTE_ADDR' => '10.0.0.1', 'HTTP_FORWARDED' => 'for=1.2.3.4, for=unknown'],
            ['trusted_proxies' => ['10.0.0.1'], 'ip_headers' => ['Forwarded']]
        );

        $this->assertSame('10.0.0.1', $request->getIp());
    }

    public function testForwardedHeader(): void
    {
        $request = $this->request(
            ['REMOTE_ADDR' => '10.0.0.1', 'HTTP_FORWARDED' => 'for=9.9.9.9;proto=http, for="[2001:db8::1]:4711";proto=https;host=example.com'],
            ['trusted_proxies' => ['10.0.0.1'], 'ip_headers' => ['Forwarded']]
        );

        $this->assertSame('2001:db8::1', $request->getIp());
        $this->assertTrue($request->isHttps());
        $this->assertSame('example.com', $request->getHost());
    }

    public function testIgnorePrivateIps(): void
    {
        $request = $this->request(
            ['REMOTE_ADDR' => '10.0.0.1', 'HTTP_X_FORWARDED_FOR' => '1.2.3.4, 192.168.1.5'],
            ['trusted_proxies' => ['10.0.0.1'], 'ignore_private_ips' => true]
        );

        $this->assertSame('1.2.3.4', $request->getIp());
    }

    public function testIsLocalhost(): void
    {
        $request = $this->request(['REMOTE_ADDR' => '::1']);

        $this->assertTrue($request->isLocalhost());
        $this->assertTrue($request->isLocalhost('127.1.2.3'));
        $this->assertFalse($request->isLocalhost('128.0.0.1'));
        $this->assertFalse($request->isLocalhost('bad'));
    }

    /*
     * Protocol and host
     */

    public function testHttps(): void
    {
        $this->assertTrue($this->request(['HTTPS' => 'on'])->isHttps());
        $this->assertFalse($this->request(['HTTPS' => 'off'])->isHttps());
        $this->assertFalse($this->request(['REMOTE_ADDR' => '8.8.8.8', 'HTTP_X_FORWARDED_PROTO' => 'https'])->isHttps());
    }

    public function testForwardedProtoIgnoresClientValues(): void
    {
        $options = ['trusted_proxies' => ['10.0.0.0/8']];

        // Single proxy appending to a value sent by the client

        $request = $this->request(['REMOTE_ADDR' => '10.0.0.1', 'HTTP_X_FORWARDED_FOR' => '1.2.3.4', 'HTTP_X_FORWARDED_PROTO' => 'https, http'], $options);
        $this->assertFalse($request->isHttps());

        // Two proxies, each appending

        $request = $this->request(['REMOTE_ADDR' => '10.0.0.2', 'HTTP_X_FORWARDED_FOR' => '1.2.3.4, 10.0.0.1', 'HTTP_X_FORWARDED_PROTO' => 'https, http'], $options);
        $this->assertTrue($request->isHttps());

        // Single value set by the proxy

        $request = $this->request(['REMOTE_ADDR' => '10.0.0.1', 'HTTP_X_FORWARDED_PROTO' => 'https'], $options);
        $this->assertTrue($request->isHttps());
    }

    public function testHost(): void
    {
        $this->assertSame('example.com:8080', $this->request(['HTTP_HOST' => 'example.com:8080'])->getHost());
        $this->assertSame('server.com', $this->request(['HTTP_HOST' => '', 'SERVER_NAME' => 'server.com'])->getHost());
        $this->assertSame('', $this->request(['HTTP_HOST' => 'evil.com/<x>'])->getHost());
        $this->assertSame('[::1]:80', $this->request(['HTTP_HOST' => '[::1]:80'])->getHost());
    }

    public function testAllowedHosts(): void
    {
        $options = ['allowed_hosts' => ['example.com', 'www.example.com']];

        $this->assertSame('WWW.example.com:443', $this->request(['HTTP_HOST' => 'WWW.example.com:443'], $options)->getHost());
        $this->assertSame('example.com', $this->request(['HTTP_HOST' => 'evil.com'], $options)->getHost());
        $this->assertSame('example.com', $this->request(['HTTP_HOST' => 'evil.com/<x>'], $options)->getHost());
    }

    public function testForwardedHostRequiresTrustedProxy(): void
    {
        $server = ['REMOTE_ADDR' => '10.0.0.1', 'HTTP_HOST' => 'internal', 'HTTP_X_FORWARDED_HOST' => 'example.com'];

        $this->assertSame('internal', $this->request($server)->getHost());
        $this->assertSame('example.com', $this->request($server, ['trusted_proxies' => ['10.0.0.1']])->getHost());
    }

    /*
     * Request parts
     */

    public function testRequestParts(): void
    {
        $request = $this->request(
            ['REQUEST_METHOD' => 'GET', 'HTTPS' => 'on', 'HTTP_HOST' => 'example.com', 'REQUEST_URI' => '/path?a=1', 'QUERY_STRING' => 'a=1'],
            get: ['a' => '1']
        );

        $this->assertSame('https://example.com/path', $request->getUrl());
        $this->assertSame('https://example.com/path?a=1', $request->getUrl(true));
        $this->assertSame(['a' => '1'], $request->getRequestPart(Request::PART_QUERY));
        $this->assertSame('/path', $request->getRequestPart(Request::PART_PATH));
        $this->assertSame('', $request->getRequestPart('invalid'));
    }

    public function testAbsoluteFormRequestUri(): void
    {
        $this->assertSame('http://a.com/x', $this->request(['HTTP_HOST' => 'a.com', 'REQUEST_URI' => 'http://a.com/x?y=1'])->getUrl());
        $this->assertSame('http://a.com/', $this->request(['HTTP_HOST' => 'a.com', 'REQUEST_URI' => 'http://a.com'])->getUrl());
    }

    public function testIsCli(): void
    {
        $this->assertSame(PHP_SAPI === 'cli' || PHP_SAPI === 'phpdbg', Request::isCli());
    }

}
