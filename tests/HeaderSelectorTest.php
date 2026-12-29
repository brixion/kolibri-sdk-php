<?php

declare(strict_types=1);

namespace Brixion\Kolibri\Tests;

use Brixion\Kolibri\HeaderSelector;
use PHPUnit\Framework\TestCase;

final class HeaderSelectorTest extends TestCase
{
    public function testWeightedAcceptHeadersKeepTheirOrder(): void
    {
        $headers = (new HeaderSelector())->selectHeaders(
            ['application/json', 'text/json;q=0.5', 'text/plain;q=0.2'],
            'application/json',
            false,
        );

        self::assertSame('application/json,text/json;q=0.9,text/plain;q=0.8', $headers['Accept']);
    }
}
