<?php

declare(strict_types=1);

namespace Brixion\Kolibri\Tests;

use Brixion\Kolibri\Api\BidsApi;
use Brixion\Kolibri\ApiException;
use Brixion\Kolibri\Model\BidsSearchRequest;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class TransferErrorTest extends TestCase
{
    public function testRequestBodyIsJsonEncoded(): void
    {
        $handler = new MockHandler([new Response(200, [], '{}')]);

        $this->api($handler)->bidsSearch('agency', new BidsSearchRequest(['page_number' => 2]));

        $request = $handler->getLastRequest();
        self::assertNotNull($request);
        self::assertJson((string) $request->getBody());
    }

    #[DataProvider('failuresWithoutResponse')]
    public function testFailureWithoutResponseBecomesApiException(\Throwable $failure): void
    {
        try {
            $this->api(new MockHandler([$failure]))->bidsRead('bid', 'agency');
            self::fail('Expected an ApiException.');
        } catch (ApiException $exception) {
            self::assertStringContainsString('boom', $exception->getMessage());
            self::assertNull($exception->getResponseBody());
            self::assertSame($failure, $exception->getPrevious());
        }
    }

    #[DataProvider('failuresWithoutResponse')]
    public function testAsyncFailureWithoutResponseBecomesApiException(\Throwable $failure): void
    {
        $this->expectException(ApiException::class);
        $this->expectExceptionMessage('boom');

        $this->api(new MockHandler([$failure]))->bidsReadAsync('bid', 'agency')->wait();
    }

    public function testErrorResponseKeepsStatusAndBody(): void
    {
        foreach (['bidsRead', 'bidsReadAsync'] as $method) {
            $handler = new MockHandler([new Response(500, ['X-Test' => 'yes'], '{"message":"broken"}')]);

            try {
                $result = $this->api($handler)->{$method}('bid', 'agency');
                $result->wait();
                self::fail('Expected an ApiException.');
            } catch (ApiException $exception) {
                self::assertSame(500, $exception->getCode());
                self::assertSame('{"message":"broken"}', $exception->getResponseBody());
                self::assertSame(['yes'], $exception->getResponseHeaders()['X-Test'] ?? null);
            }
        }
    }

    /**
     * @return iterable<string, array{\Throwable}>
     */
    public static function failuresWithoutResponse(): iterable
    {
        $request = new Request('GET', 'https://example.test');

        yield 'request' => [new RequestException('boom', $request)];
        yield 'connect' => [new ConnectException('boom', $request)];
    }

    private function api(MockHandler $handler): BidsApi
    {
        return new BidsApi(new Client(['handler' => HandlerStack::create($handler)]));
    }
}
