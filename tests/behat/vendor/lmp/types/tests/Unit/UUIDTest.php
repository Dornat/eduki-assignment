<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Unit;

use LMP\Types\Scalar\UUID;
use PHPUnit\Framework\TestCase;

class UUIDTest extends TestCase
{
    /**
     * @dataProvider validUUIDsProvider
     */
    public function testValidValues($value)
    {
        $this->assertTrue(UUID::isValid($value), "Expected '$value' to be a valid UUID");
    }

    /**
     * @dataProvider invalidUUIDsProvider
     */
    public function testInvalidValues($value)
    {
        $this->assertFalse(UUID::isValid($value), "Expected '$value' to be an invalid UUID");
    }

    public function validUUIDsProvider(): array
    {
        return [
            ['123e4567-e89b-4f16-a9c5-db02b3456789'],
            ['AABBCCDD-11EE-4F22-8344-5566778899AA'],
            ['fAa1B2c3-D4E5-4F67-89A0-b1C2D3E4F567'],
        ];
    }

    public function invalidUUIDsProvider(): array
    {
        return [
            [''],
            ['123e4567-e89b-4f16-a9c5-db02bG456789'],
            ['123e4567e89b4f16a9c5db02b3456789'],
            ['AA-BB-CC-DD-EE-FF-GG-HH'],
            ['This is not a UUID'],
        ];
    }
}
