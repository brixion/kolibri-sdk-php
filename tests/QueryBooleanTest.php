<?php

declare(strict_types=1);

namespace Brixion\Kolibri\Tests;

use Brixion\Kolibri\Api\AgendaItemsApi;
use PHPUnit\Framework\TestCase;

final class QueryBooleanTest extends TestCase
{
    public function testBooleansAreSentAsTrueAndFalse(): void
    {
        self::assertSame('isConfirmed=true', $this->query(true));
        self::assertSame('isConfirmed=false', $this->query(false));
        self::assertSame('', $this->query(null));
    }

    private function query(?bool $confirmed): string
    {
        return (new AgendaItemsApi())
            ->agendaItemsSearchAndExportRequest('agency', is_confirmed: $confirmed)
            ->getUri()
            ->getQuery();
    }
}
