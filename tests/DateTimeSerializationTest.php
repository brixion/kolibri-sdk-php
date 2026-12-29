<?php

declare(strict_types=1);

namespace Brixion\Kolibri\Tests;

use Brixion\Kolibri\Model\AgendaItem;
use Brixion\Kolibri\ObjectSerializer;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class DateTimeSerializationTest extends TestCase
{
    private const EXPECTED = '2026-01-02T03:04:05+00:00';

    #[DataProvider('dates')]
    public function testModelDateIsSerialized(\DateTimeInterface $date): void
    {
        $item = (new AgendaItem())->setStartDateTime($date);

        self::assertSame(
            ['startDateTime' => self::EXPECTED],
            (array) ObjectSerializer::sanitizeForSerialization($item),
        );
        self::assertSame('2026-01-02', ObjectSerializer::sanitizeForSerialization($date, '\DateTime', 'date'));
    }

    #[DataProvider('dates')]
    public function testDateParameterIsSerialized(\DateTimeInterface $date): void
    {
        self::assertSame(['from' => self::EXPECTED], ObjectSerializer::toQueryValue($date, 'from', '\DateTime'));
        self::assertSame(self::EXPECTED, ObjectSerializer::toHeaderValue($date));
        self::assertSame(rawurlencode(self::EXPECTED), ObjectSerializer::toPathValue($date));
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
