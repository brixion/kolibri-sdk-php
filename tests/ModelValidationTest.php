<?php

declare(strict_types=1);

namespace Brixion\Kolibri\Tests;

use Brixion\Kolibri\Model\AgendaItem;
use Brixion\Kolibri\Model\ModelInterface;
use PHPUnit\Framework\TestCase;

final class ModelValidationTest extends TestCase
{
    public function testMissingRequiredFieldIsReportedOnce(): void
    {
        $messages = array_filter(
            (new AgendaItem())->listInvalidProperties(),
            static fn(string $message): bool => str_contains($message, "'id'"),
        );

        self::assertSame(["'id' can't be null"], array_values($messages));
        self::assertFalse((new AgendaItem())->valid());
    }

    public function testTooShortValueIsStillReported(): void
    {
        $messages = implode("\n", (new AgendaItem(['id' => '']))->listInvalidProperties());

        self::assertStringContainsString("invalid value for 'id', the character length must be bigger than", $messages);
    }

    public function testEveryEmptyModelCanBeValidated(): void
    {
        $checked = 0;

        foreach (glob(__DIR__ . '/../src/Model/*.php') ?: [] as $file) {
            $class = 'Brixion\\Kolibri\\Model\\' . basename($file, '.php');

            if (is_subclass_of($class, ModelInterface::class)) {
                foreach ((new $class())->listInvalidProperties() as $message) {
                    self::assertStringEndsWith("can't be null", $message, $class);
                }
                ++$checked;
            }
        }

        self::assertGreaterThan(900, $checked);
    }
}
