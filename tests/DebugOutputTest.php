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

final class DebugOutputTest extends TestCase
{
    public function testDebugOutputHidesSecretAndToken(): void
    {
        $handler = HandlerStack::create(new MockHandler([
            new Response(200, [], '{"access_token":"my-token","expires_in":3600}'),
        ]));
        $credentials = new ClientCredentials('my-id', 'my-secret', httpClient: new Client(['handler' => $handler]));
        self::assertSame('my-token', $credentials->getAccessToken());

        ob_start();
        var_dump($credentials);
        $output = ob_get_clean() . print_r($credentials, true) . print_r(Kolibri::fromCredentials($credentials), true);

        self::assertStringContainsString('my-id', $output);
        self::assertStringNotContainsString('my-secret', $output);
        self::assertStringNotContainsString('my-token', $output);
    }
}
