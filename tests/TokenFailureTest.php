<?php

declare(strict_types=1);

namespace Brixion\Kolibri\Tests;

use Brixion\Kolibri\AccessTokenMiddleware;
use Brixion\Kolibri\Api\BidsApi;
use Brixion\Kolibri\ApiException;
use Brixion\Kolibri\ClientCredentials;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class TokenFailureTest extends TestCase
{
    public function testRejectedCredentialsBecomeApiException(): void
    {
        $credentials = $this->credentials(new Response(400, [], '{"error":"invalid_client"}'));

        try {
            (new BidsApi(new Client(), $credentials->createConfiguration()))->bidsRead('bid', 'agency');
            self::fail('Expected an ApiException.');
        } catch (ApiException $exception) {
            self::assertSame(400, $exception->getCode());
            self::assertSame('{"error":"invalid_client"}', $exception->getResponseBody());
        }
    }

    #[DataProvider('unusableTokenResponses')]
    public function testUnusableTokenResponseBecomesApiException(Response|\Throwable $response): void
    {
        $this->expectException(ApiException::class);

        $this->credentials($response)->getAccessToken();
    }

    /**
     * @return iterable<string, array{Response|\Throwable}>
     */
    public static function unusableTokenResponses(): iterable
    {
        yield 'network failure' => [new ConnectException('boom', new Request('POST', 'connect/token'))];
        yield 'no json' => [new Response(200, [], '<html></html>')];
        yield 'no token' => [new Response(200, [], '{}')];
    }

    public function testFailedRefreshKeepsTheTokenError(): void
    {
        foreach (['bidsRead', 'bidsReadAsync'] as $method) {
            $credentials = $this->credentials(
                new Response(200, [], '{"access_token":"old","expires_in":3600}'),
                new Response(400, [], '{"error":"invalid_client"}'),
            );
            $stack = HandlerStack::create(new MockHandler([new Response(401)]));
            $stack->push(new AccessTokenMiddleware($credentials));
            $api = new BidsApi(new Client(['handler' => $stack]), $credentials->createConfiguration());

            try {
                $result = $api->{$method}('bid', 'agency');
                $result->wait();
                self::fail('Expected an ApiException.');
            } catch (ApiException $exception) {
                self::assertSame(400, $exception->getCode(), $method);
                self::assertSame('{"error":"invalid_client"}', $exception->getResponseBody(), $method);
            }
        }
    }

    private function credentials(Response|\Throwable ...$responses): ClientCredentials
    {
        $client = new Client(['handler' => HandlerStack::create(new MockHandler(array_values($responses)))]);

        return new ClientCredentials('id', 'secret', httpClient: $client);
    }
}
