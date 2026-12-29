<?php

declare(strict_types=1);

namespace Brixion\Kolibri\Tests;

use Brixion\Kolibri\Model\ContactPerson;
use Brixion\Kolibri\Model\ModelInterface;
use Brixion\Kolibri\ObjectSerializer;
use PHPUnit\Framework\TestCase;

final class NullValueTest extends TestCase
{
    public function testNullClearsTheFieldAndLeavesItOutOfTheRequest(): void
    {
        $person = (new ContactPerson())->setFirstName('Robin')->setLastName('Jansen')->setLastName(null);

        self::assertNull($person->getLastName());
        self::assertSame(['firstName' => 'Robin'], (array) ObjectSerializer::sanitizeForSerialization($person));
    }

    public function testEverySetterAcceptsNull(): void
    {
        $checked = 0;

        foreach (glob(__DIR__ . '/../src/Model/*.php') ?: [] as $file) {
            $class = 'Brixion\\Kolibri\\Model\\' . basename($file, '.php');

            if (!is_subclass_of($class, ModelInterface::class)) {
                continue;
            }

            $model = new $class();
            foreach ($class::setters() as $property => $setter) {
                $model->{$setter}(null);
                self::assertNull($model->{$class::getters()[$property]}(), "{$class}::{$setter}()");
                ++$checked;
            }
        }

        self::assertGreaterThan(6000, $checked);
    }
}
