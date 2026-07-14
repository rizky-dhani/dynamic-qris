<?php

declare(strict_types=1);

namespace Da1shiq\DynamicQris\Tests\Unit;

use Da1shiq\DynamicQris\Validator;
use Da1shiq\DynamicQris\Tests\TestCase;

class ValidatorTest extends TestCase
{
    public function test_validate_valid_static_qris(): void
    {
        $this->assertTrue(Validator::validate(self::STATIC_QRIS));
    }

    public function test_validate_valid_dynamic_qris(): void
    {
        $this->assertTrue(Validator::validate(self::DYNAMIC_QRIS));
    }

    public function test_validate_valid_dynamic_qris_with_fee(): void
    {
        $this->assertTrue(Validator::validate(self::DYNAMIC_QRIS_WITH_FEE));
    }

    public function test_validate_empty_string_fails(): void
    {
        $errors = Validator::validateWithErrors('');
        $this->assertNotEmpty($errors);
        $this->assertStringContainsString('Empty', $errors[0]);
    }

    public function test_validate_corrupted_crc_fails(): void
    {
        // Corrupt the last character of CRC
        $corrupted = substr(self::STATIC_QRIS, 0, -1) . 'X';
        $errors = Validator::validateWithErrors($corrupted);

        $this->assertNotEmpty($errors);
        $this->assertStringContainsString('CRC', $errors[0]);
    }

    public function test_validate_truncated_payload_fails(): void
    {
        $truncated = substr(self::STATIC_QRIS, 0, -20);
        $errors = Validator::validateWithErrors($truncated);

        $this->assertNotEmpty($errors);
    }

    public function test_validate_missing_tag_00_fails(): void
    {
        // Build payload without tag 00
        $payload = '0102115904TEST630464B7';
        $errors = Validator::validateWithErrors($payload);

        $this->assertNotEmpty($errors);
        $this->assertStringContainsString('tag 00', $errors[0]);
    }

    public function test_validate_wrong_tag_00_value_fails(): void
    {
        $payload = '0002990102115904TEST63049A90';
        $errors = Validator::validateWithErrors($payload);

        $this->assertNotEmpty($errors);
        $this->assertStringContainsString('tag 00', $errors[0]);
    }

    public function test_validate_with_errors_returns_array(): void
    {
        $errors = Validator::validateWithErrors(self::STATIC_QRIS);

        $this->assertSame([], $errors);
    }

    public function test_validate_corrupted_body_fails(): void
    {
        // Replace merchant name with different content
        $parts = str_split(self::STATIC_QRIS, 2);
        $corrupted = self::STATIC_QRIS;
        // Corrupt a character in the middle
        $pos = (int)(strlen(self::STATIC_QRIS) / 2);
        $corrupted[$pos] = $corrupted[$pos] === 'A' ? 'B' : 'A';

        $errors = Validator::validateWithErrors($corrupted);

        $this->assertNotEmpty($errors);
    }
}
