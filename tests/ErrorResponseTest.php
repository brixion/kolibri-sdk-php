<?php

declare(strict_types=1);

namespace Brixion\Kolibri\Tests;

use Brixion\Kolibri\ApiException;
use Brixion\Kolibri\Configuration;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Error responses are always thrown, also when the HTTP client itself does not throw on them.
 */
final class ErrorResponseTest extends TestCase
{
    /**
     * @param class-string $class
     */
    #[DataProvider('operations')]
    public function testErrorResponseIsThrown(string $class, string $operation): void
    {
        foreach ([$operation, $operation . 'Async'] as $name) {
            foreach ([400, 403, 404, 409, 500] as $status) {
                $handler = HandlerStack::create(new MockHandler([new Response($status, [], '{"message":"broken"}')]));
                $api = new $class(new Client(['handler' => $handler, 'http_errors' => false]), new Configuration());
                $method = new \ReflectionMethod($api, $name);

                try {
                    $result = $method->invokeArgs($api, self::arguments($method));

                    if ($result instanceof PromiseInterface) {
                        $result->wait();
                    }

                    self::fail("{$name} returned a {$status} response instead of throwing it.");
                } catch (ApiException $exception) {
                    self::assertSame($status, $exception->getCode());
                    self::assertSame('{"message":"broken"}', $exception->getResponseBody());
                }
            }
        }
    }

    /**
     * @param class-string $class
     */
    #[DataProvider('operations')]
    public function testReturnTypeOnlyNamesTheSuccessfulResponse(string $class, string $operation): void
    {
        foreach ([$operation, $operation . 'WithHttpInfo'] as $name) {
            $doc = (string) (new \ReflectionMethod($class, $name))->getDocComment();

            self::assertSame(1, preg_match('/@return ([^\n]+)/', $doc, $match));
            self::assertStringNotContainsString('|', $match[1]);
            self::assertStringNotContainsString('HttpError', $match[1]);
            self::assertStringNotContainsString('ErrorResponse', $match[1]);
        }
    }

    /**
     * @return iterable<string, array{class-string, string}>
     */
    public static function operations(): iterable
    {
        foreach (glob(__DIR__ . '/../src/Api/*.php') ?: [] as $file) {
            /** @var class-string $class */
            $class = 'Brixion\Kolibri\Api\\' . basename($file, '.php');

            foreach ((new \ReflectionClass($class))->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
                if (str_ends_with($method->getName(), 'AsyncWithHttpInfo')) {
                    $operation = substr($method->getName(), 0, -\strlen('AsyncWithHttpInfo'));

                    yield basename($file, '.php') . '::' . $operation => [$class, $operation];
                }
            }
        }
    }

    /**
     * @return list<string>
     */
    private static function arguments(\ReflectionMethod $method): array
    {
        return array_fill(0, $method->getNumberOfRequiredParameters(), '1');
    }
}
