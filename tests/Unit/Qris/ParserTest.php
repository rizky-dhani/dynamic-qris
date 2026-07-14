<?php

declare(strict_types=1);

namespace Da1shiq\DynamicQris\Tests\Unit\Qris;

use Da1shiq\DynamicQris\Enums\QrisType;
use Da1shiq\DynamicQris\Qris\Parser;
use Da1shiq\DynamicQris\Tests\TestCase;

class ParserTest extends TestCase
{
    public function test_parse_static_qris_type(): void
    {
        $payload = Parser::parse(self::STATIC_QRIS);

        $this->assertSame(QrisType::Static, $payload->type);
    }

    public function test_parse_dynamic_qris_type(): void
    {
        $payload = Parser::parse(self::DYNAMIC_QRIS);

        $this->assertSame(QrisType::Dynamic, $payload->type);
    }

    public function test_parse_merchant_name(): void
    {
        $payload = Parser::parse(self::STATIC_QRIS);

        $this->assertSame('KOPI SUSU JAYA', $payload->merchantName);
    }

    public function test_parse_merchant_city(): void
    {
        $payload = Parser::parse(self::STATIC_QRIS);

        $this->assertSame('JAKARTA PUSAT', $payload->merchantCity);
    }

    public function test_parse_currency(): void
    {
        $payload = Parser::parse(self::STATIC_QRIS);

        $this->assertSame('360', $payload->currency);
    }

    public function test_parse_country_code(): void
    {
        $payload = Parser::parse(self::STATIC_QRIS);

        $this->assertSame('ID', $payload->countryCode);
    }

    public function test_parse_mcc(): void
    {
        $payload = Parser::parse(self::STATIC_QRIS);

        $this->assertSame('5411', $payload->merchantCategoryCode);
    }

    public function test_parse_merchant_accounts(): void
    {
        $payload = Parser::parse(self::STATIC_QRIS);

        $this->assertCount(1, $payload->merchantAccounts);
        $this->assertSame('ID.CO.QRIS.WWW', $payload->merchantAccounts[0]->guid);
        $this->assertSame('936000123456789002', $payload->merchantAccounts[0]->merchantId);
        $this->assertSame('123456789012345', $payload->merchantAccounts[0]->terminalId);
        $this->assertSame('PLRG0899', $payload->merchantAccounts[0]->merchantCriteria);
    }

    public function test_parse_static_has_no_amount(): void
    {
        $payload = Parser::parse(self::STATIC_QRIS);

        $this->assertNull($payload->amount);
    }

    public function test_parse_dynamic_has_amount(): void
    {
        $payload = Parser::parse(self::DYNAMIC_QRIS);

        $this->assertSame('50000', $payload->amount);
    }

    public function test_parse_dynamic_with_fee(): void
    {
        $payload = Parser::parse(self::DYNAMIC_QRIS_WITH_FEE);

        $this->assertSame('50000', $payload->amount);
        $this->assertNotNull($payload->tipIndicator);
        $this->assertSame('02', $payload->tipIndicator->value);
        $this->assertSame('1000', $payload->tipFixed);
    }

    public function test_parse_crc_stored(): void
    {
        $payload = Parser::parse(self::STATIC_QRIS);

        $this->assertSame('AD95', $payload->crc);
    }
}
