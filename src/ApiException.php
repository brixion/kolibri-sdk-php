<?php

declare(strict_types=1);

/**
 * Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri;

use Exception;
use Psr\Http\Message\ResponseInterface;

/**
 * API error raised for non-successful HTTP responses.
 */
class ApiException extends Exception
{
    /**
     * The HTTP body of the server response either as Json or string.
     *
     * @var \stdClass|string|null
     */
    protected $responseBody;

    /**
     * The HTTP header of the server response.
     *
     * @var string[][]|null
     */
    protected $responseHeaders;

    /**
     * The deserialized response object
     *
     * @var \stdClass|string|null
     */
    protected $responseObject;

    /**
     * Constructor
     *
     * @param string                $message         Error message
     * @param int                   $code            HTTP status code
     * @param string[][]|null       $responseHeaders HTTP response header
     * @param \stdClass|string|null $responseBody    HTTP decoded body of the server response either as \stdClass or string
     * @param \Throwable|null       $previous        Underlying failure
     */
    public function __construct($message = "", $code = 0, $responseHeaders = [], $responseBody = null, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
        $this->responseHeaders = $responseHeaders;
        $this->responseBody = $responseBody;
    }

    /**
     * Wraps an HTTP client failure, with or without a server response.
     */
    public static function fromTransferFailure(\Throwable $failure): self
    {
        if ($failure instanceof self) {
            return $failure;
        }

        $response = self::responseFrom($failure);

        return new self(
            "[{$failure->getCode()}] {$failure->getMessage()}",
            (int) $failure->getCode(),
            $response?->getHeaders(),
            $response !== null ? (string) $response->getBody() : null,
            $failure,
        );
    }

    /**
     * Finds the server response on a client exception.
     *
     * Guzzle 7 exposes getResponse() on RequestException, Guzzle 8 only on ResponseException.
     *
     * @internal
     */
    public static function responseFrom(\Throwable $failure): ?ResponseInterface
    {
        if (!method_exists($failure, 'getResponse')) {
            return null;
        }

        $response = $failure->getResponse();

        return $response instanceof ResponseInterface ? $response : null;
    }

    /**
     * Gets the HTTP response header
     *
     * @return string[][]|null HTTP response header
     */
    public function getResponseHeaders()
    {
        return $this->responseHeaders;
    }

    /**
     * Gets the HTTP body of the server response either as Json or string
     *
     * @return \stdClass|string|null HTTP body of the server response either as \stdClass or string
     */
    public function getResponseBody()
    {
        return $this->responseBody;
    }

    /**
     * Sets the deserialized response object (during deserialization)
     *
     * @param mixed $obj Deserialized response object
     *
     * @return void
     */
    public function setResponseObject($obj)
    {
        $this->responseObject = $obj;
    }

    /**
     * Gets the deserialized response object (during deserialization)
     *
     * @return mixed the deserialized response object
     */
    public function getResponseObject()
    {
        return $this->responseObject;
    }
}
