<?php

declare(strict_types=1);

namespace Brixion\Kolibri\Tests;

use Brixion\Kolibri\ClientCredentials;
use Brixion\Kolibri\Kolibri;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

final class TimeoutTest extends TestCase
{
    public function testApiCallsGetThirtySecondsByDefault(): void
    {
        self::assertSame(30.0, $this->apiTimeout(Kolibri::sandbox('id', 'secret')));
        self::assertSame(30.0, $this->apiTimeout(Kolibri::live('id', 'secret')));
    }

    public function testApiTimeoutIsConfigurable(): void
    {
        self::assertSame(90.0, $this->apiTimeout(Kolibri::sandbox('id', 'secret', apiTimeout: 90.0)));
        self::assertSame(90.0, $this->apiTimeout(Kolibri::live('id', 'secret', apiTimeout: 90.0)));
    }

    public function testTokenTimeoutDoesNotChangeTheApiTimeout(): void
    {
        $credentials = new ClientCredentials('id', 'secret', timeout: 2.0);

        self::assertSame(30.0, $this->apiTimeout(Kolibri::fromCredentials($credentials)));
    }

    /**
     * Sends a request through the SDK client and reads the timeout that reaches the handler.
     */
    private function apiTimeout(Kolibri $kolibri): mixed
    {
        $tokenClient = new Client(['handler' => HandlerStack::create(new MockHandler([
            new Response(200, [], '{"access_token":"token","expires_in":3600}'),
        ]))]);
        (new \ReflectionProperty(ClientCredentials::class, 'httpClient'))->setValue($kolibri->getAuth(), $tokenClient);

        $handler = new MockHandler([new Response(200)]);
        $stack = (new \ReflectionProperty(Client::class, 'config'))->getValue($kolibri->getHttpClient())['handler'];
        self::assertInstanceOf(HandlerStack::class, $stack);
        $stack->setHandler($handler);

        $kolibri->getHttpClient()->request('GET', 'v3/version');

        return $handler->getLastOptions()['timeout'] ?? null;
    }
}
