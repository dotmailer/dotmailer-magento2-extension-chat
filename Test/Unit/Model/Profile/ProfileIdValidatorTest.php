<?php

namespace Dotdigitalgroup\Chat\Test\Unit\Model\Profile;

use Dotdigitalgroup\Chat\Model\Profile\ProfileIdValidator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ProfileIdValidatorTest extends TestCase
{
    /**
     * @dataProvider validProvider
     * @param mixed $value
     */
    #[DataProvider('validProvider')]
    public function testValid($value)
    {
        $this->assertTrue((new ProfileIdValidator())->isValid($value));
    }

    /**
     * @dataProvider invalidProvider
     * @param mixed $value
     */
    #[DataProvider('invalidProvider')]
    public function testInvalid($value)
    {
        $this->assertFalse((new ProfileIdValidator())->isValid($value));
    }

    public static function validProvider(): array
    {
        return [
            ['anon_123e4567-e89b-42d3-a456-426614174000'],
            ['abc_DEF-123'],
        ];
    }

    public static function invalidProvider(): array
    {
        return [
            [null],
            [''],
            [['a']],
            ['../x'],
            ['a/b'],
            ["abc\n"],
            ['a b'],
            ['a?b=1'],
            [str_repeat('a', 129)],
        ];
    }
}
