<?php

declare(strict_types=1);

namespace Brixion\Kolibri\Tests;

use Brixion\Kolibri\Model\ModelInterface;
use Brixion\Kolibri\Model\ObjectAssignment;
use Brixion\Kolibri\ObjectSerializer;
use PHPUnit\Framework\TestCase;

final class DefaultValueTest extends TestCase
{
    public function testUntouchedFieldsAreNotSentBack(): void
    {
        $assignment = ObjectSerializer::deserialize(
            (object) ['id' => 'abc'],
            '\\' . ObjectAssignment::class,
        );

        self::assertSame(['id' => 'abc'], (array) ObjectSerializer::sanitizeForSerialization($assignment));
    }

    public function testExplicitEmptyStringIsSent(): void
    {
        $assignment = (new ObjectAssignment())->setCompanyName('');

        self::assertSame(['companyName' => ''], (array) ObjectSerializer::sanitizeForSerialization($assignment));
    }

    public function testNewModelsSerializeToAnEmptyObject(): void
    {
        $checked = 0;

        foreach (glob(__DIR__ . '/../src/Model/*.php') ?: [] as $file) {
            $class = 'Brixion\\Kolibri\\Model\\' . basename($file, '.php');

            if (is_subclass_of($class, ModelInterface::class)) {
                self::assertSame([], (array) ObjectSerializer::sanitizeForSerialization(new $class()), $class);
                ++$checked;
            }
        }

        self::assertGreaterThan(900, $checked);
    }
}
