<?php

declare(strict_types=1);

namespace Brixion\Kolibri\Tests;

use Brixion\Kolibri\Model\ContactPerson;
use Brixion\Kolibri\Model\Gender;
use Brixion\Kolibri\Model\Language;
use Brixion\Kolibri\ObjectSerializer;
use PHPUnit\Framework\TestCase;

final class EnumTest extends TestCase
{
    public function testEnumsAreReadFromAResponse(): void
    {
        $person = $this->read(['gender' => 'Male', 'spokenLanguages' => [Language::cases()[0]->value]]);

        self::assertSame(Gender::MALE, $person->getGender());
        self::assertSame([Language::cases()[0]], $person->getSpokenLanguages());
    }

    public function testUnknownEnumValueIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("Invalid value 'Other value' for enum");

        $this->read(['gender' => 'Other value']);
    }

    public function testEnumsAreWrittenAsTheirValue(): void
    {
        $person = new ContactPerson(['gender' => Gender::FEMALE, 'spoken_languages' => [Language::cases()[0]]]);

        self::assertSame(
            ['gender' => 'Female', 'spokenLanguages' => [Language::cases()[0]->value]],
            $this->write($person),
        );
    }

    public function testStringsAreAcceptedWhenTheyMatchTheEnum(): void
    {
        self::assertSame(['gender' => 'Male'], $this->write(new ContactPerson(['gender' => 'Male'])));

        $this->expectException(\InvalidArgumentException::class);
        $this->write(new ContactPerson(['gender' => 'Other value']));
    }

    public function testEnumFromAnotherTypeIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $this->write(new ContactPerson(['gender' => Language::cases()[0]]));
    }

    public function testEnumsWorkAsRequestParameters(): void
    {
        self::assertSame('Male', ObjectSerializer::toPathValue(Gender::MALE));
        self::assertSame(['gender' => 'Male'], ObjectSerializer::toQueryValue(Gender::MALE, 'gender', 'Gender'));
        self::assertSame(
            ['gender' => ['Male', 'Female']],
            ObjectSerializer::toQueryValue([Gender::MALE, Gender::FEMALE], 'gender', 'array'),
        );
    }

    public function testEveryEnumIsAStringBackedEnum(): void
    {
        $checked = 0;

        foreach (glob(__DIR__ . '/../src/Model/*.php') ?: [] as $file) {
            $class = 'Brixion\\Kolibri\\Model\\' . basename($file, '.php');

            if (enum_exists($class)) {
                self::assertTrue(is_subclass_of($class, \BackedEnum::class), $class);
                self::assertNotEmpty($class::cases(), $class);
                ++$checked;
            }
        }

        self::assertSame(283, $checked);
    }

    /**
     * @param array<string, mixed> $data
     */
    private function read(array $data): ContactPerson
    {
        $person = ObjectSerializer::deserialize((object) $data, '\\' . ContactPerson::class);
        self::assertInstanceOf(ContactPerson::class, $person);

        return $person;
    }

    /**
     * @return array<string, mixed>
     */
    private function write(ContactPerson $person): array
    {
        return (array) ObjectSerializer::sanitizeForSerialization($person);
    }
}
