<?php

declare(strict_types=1);

namespace Da1shiq\DynamicQris\Tests\Unit\Crc;

use Da1shiq\DynamicQris\Crc\Crc16;
use Da1shiq\DynamicQris\Tests\TestCase;

class Crc16Test extends TestCase
{
    public function test_crc_empty_string(): void
    {
        // CRC-16/CCITT-FALSE of empty string with init 0xFFFF
        $crc = Crc16::calculate('');
        $this->assertSame('FFFF', $crc);
    }

    public function test_crc_known_values(): void
    {
        // Standard test vectors for CRC-16/CCITT-FALSE
        $this->assertSame('29B1', Crc16::calculate('123456789'));
        $this->assertSame('DADA', Crc16::calculate('Hello'));
        $this->assertSame('2888', Crc16::calculate('Test'));
    }

    public function test_crc_returns_uppercase_hex(): void
    {
        $crc = Crc16::calculate('data');
        $this->assertMatchesRegularExpression('/^[0-9A-F]{4}$/', $crc);
    }

    public function test_crc_deterministic(): void
    {
        $data = 'same input';
        $this->assertSame(Crc16::calculate($data), Crc16::calculate($data));
    }

    public function test_crc_different_inputs_differ(): void
    {
        $this->assertNotSame(Crc16::calculate('abc'), Crc16::calculate('xyz'));
    }
}
