<?php

declare(strict_types=1);

namespace Da1shiq\DynamicQris\Tests\Unit;

use Da1shiq\DynamicQris\Converter;
use Da1shiq\DynamicQris\Enums\FeeType;
use Da1shiq\DynamicQris\Enums\QrisType;
use Da1shiq\DynamicQris\Exception\InvalidQrisException;
use Da1shiq\DynamicQris\Validator;
use Da1shiq\DynamicQris\Tests\TestCase;

class ConverterTest extends TestCase
{
    public function test_to_dynamic_changes_type(): void
    {
        $payload = Converter::toDynamic(self::STATIC_QRIS, amount: 50000);

        $this->assertSame(QrisType::Dynamic, $payload->type);
    }

    public function test_to_dynamic_sets_amount(): void
    {
        $payload = Converter::toDynamic(self::STATIC_QRIS, amount: 50000);

        $this->assertSame('50000', $payload->amount);
    }

    public function test_to_dynamic_preserves_merchant_data(): void
    {
        $payload = Converter::toDynamic(self::STATIC_QRIS, amount: 50000);

        $this->assertSame('KOPI SUSU JAYA', $payload->merchantName);
        $this->assertSame('JAKARTA PUSAT', $payload->merchantCity);
        $this->assertSame('ID.CO.QRIS.WWW', $payload->merchantAccounts[0]->guid);
    }

    public function test_to_dynamic_string_has_valid_crc(): void
    {
        $dynamicString = Converter::toDynamicString(self::STATIC_QRIS, amount: 50000);

        $this->assertTrue(Validator::validate($dynamicString));
    }

    public function test_to_dynamic_string_ends_with_crc(): void
    {
        $dynamicString = Converter::toDynamicString(self::STATIC_QRIS, amount: 50000);

        // Should end with 6304 + 4 hex chars
        $this->assertMatchesRegularExpression('/6304[0-9A-F]{4}$/', $dynamicString);
    }

    public function test_to_dynamic_already_dynamic_throws(): void
    {
        $this->expectException(InvalidQrisException::class);
        $this->expectExceptionMessage('already dynamic');

        Converter::toDynamic(self::DYNAMIC_QRIS, amount: 50000);
    }

    public function test_to_dynamic_zero_amount_throws(): void
    {
        $this->expectException(InvalidQrisException::class);

        Converter::toDynamic(self::STATIC_QRIS, amount: 0);
    }

    public function test_to_dynamic_negative_amount_throws(): void
    {
        $this->expectException(InvalidQrisException::class);

        Converter::toDynamic(self::STATIC_QRIS, amount: -100);
    }

    public function test_to_dynamic_with_fixed_fee(): void
    {
        $payload = Converter::toDynamic(
            self::STATIC_QRIS,
            amount: 50000,
            feeType: FeeType::Fixed,
            feeValue: 1000,
        );

        $this->assertSame('50000', $payload->amount);
        $this->assertNotNull($payload->tipIndicator);
        $this->assertSame('02', $payload->tipIndicator->value);
        $this->assertSame('1000', $payload->tipFixed);
    }

    public function test_to_dynamic_with_percentage_fee(): void
    {
        $payload = Converter::toDynamic(
            self::STATIC_QRIS,
            amount: 50000,
            feeType: FeeType::Percentage,
            feeValue: 1.5,
        );

        $this->assertNotNull($payload->tipIndicator);
        $this->assertSame('03', $payload->tipIndicator->value);
        $this->assertSame('1.5', $payload->tipPercentage);
    }

    public function test_to_dynamic_with_decimal_amount(): void
    {
        $payload = Converter::toDynamic(self::STATIC_QRIS, amount: 12500.50);

        $this->assertSame('12500.5', $payload->amount);
    }

    public function test_to_dynamic_output_is_parseable(): void
    {
        $dynamicString = Converter::toDynamicString(self::STATIC_QRIS, amount: 50000);

        $parsed = \Da1shiq\DynamicQris\Qris\Parser::parse($dynamicString);

        $this->assertSame(QrisType::Dynamic, $parsed->type);
        $this->assertSame('50000', $parsed->amount);
    }

    public function test_to_dynamic_without_fee_has_no_tip_fields(): void
    {
        $payload = Converter::toDynamic(self::STATIC_QRIS, amount: 50000);

        $this->assertNull($payload->tipIndicator);
        $this->assertNull($payload->tipFixed);
        $this->assertNull($payload->tipPercentage);
    }
}
