<?php

declare(strict_types=1);

namespace Brixion\Kolibri\Tests;

use Brixion\Kolibri\Api\AgendaItemsApi;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class QueryDateTest extends TestCase
{
    #[DataProvider('dates')]
    public function testDateIsSentAsIso8601(\DateTimeInterface $date): void
    {
        $request = (new AgendaItemsApi())->agendaItemsSearchAndExportRequest('agency', period_date_time_min: $date);

        self::assertSame(
            'periodDateTimeMin=' . rawurlencode('2026-01-02T03:04:05+00:00'),
            $request->getUri()->getQuery(),
        );
    }

    /**
     * @return iterable<string, array{\DateTimeInterface}>
     */
    public static function dates(): iterable
    {
        yield 'mutable' => [new \DateTime('2026-01-02T03:04:05Z')];
        yield 'immutable' => [new \DateTimeImmutable('2026-01-02T03:04:05Z')];
    }
}
