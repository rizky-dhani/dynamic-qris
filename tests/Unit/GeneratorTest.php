<?php

declare(strict_types=1);

namespace Da1shiq\DynamicQris\Tests\Unit;

use Da1shiq\DynamicQris\Enums\FeeType;
use Da1shiq\DynamicQris\Enums\QrisType;
use Da1shiq\DynamicQris\Generator;
use Da1shiq\DynamicQris\Qris\Parser;
use Da1shiq\DynamicQris\Validator;
use Da1shiq\DynamicQris\Tests\TestCase;

class GeneratorTest extends TestCase
{
    public function test_generate_static_qris(): void
    {
        $payload = Generator::generate(
            acquirerId: 'ID.CO.QRIS.WWW',
            merchantId: '936000123456789002',
            merchantName: 'KOPI SUSU JAYA',
            merchantCity: 'JAKARTA PUSAT',
        );

        $this->assertSame(QrisType::Static, $payload->type);
        $this->assertNull($payload->amount);
    }

    public function test_generate_dynamic_qris(): void
    {
        $payload = Generator::generate(
            acquirerId: 'ID.CO.QRIS.WWW',
            merchantId: '936000123456789002',
            merchantName: 'KOPI SUSU JAYA',
            merchantCity: 'JAKARTA PUSAT',
            amount: 50000,
        );

        $this->assertSame(QrisType::Dynamic, $payload->type);
        $this->assertSame('50000', $payload->amount);
    }

    public function test_generate_with_fee(): void
    {
        $payload = Generator::generate(
            acquirerId: 'ID.CO.QRIS.WWW',
            merchantId: '936000123456789002',
            merchantName: 'KOPI SUSU JAYA',
            merchantCity: 'JAKARTA PUSAT',
            amount: 50000,
            feeType: FeeType::Fixed,
            feeValue: 1000,
        );

        $this->assertSame(QrisType::Dynamic, $payload->type);
        $this->assertNotNull($payload->tipIndicator);
        $this->assertSame('02', $payload->tipIndicator->value);
        $this->assertSame('1000', $payload->tipFixed);
    }

    public function test_generate_to_string_has_valid_crc(): void
    {
        $payload = Generator::generate(
            acquirerId: 'ID.CO.QRIS.WWW',
            merchantId: '936000123456789002',
            merchantName: 'KOPI SUSU JAYA',
            merchantCity: 'JAKARTA PUSAT',
            amount: 50000,
        );

        $qrisString = $payload->toString();

        $this->assertTrue(Validator::validate($qrisString));
    }

    public function test_generate_round_trip(): void
    {
        $payload = Generator::generate(
            acquirerId: 'ID.CO.QRIS.WWW',
            merchantId: '936000123456789002',
            merchantName: 'KOPI SUSU JAYA',
            merchantCity: 'JAKARTA PUSAT',
            amount: 50000,
            terminalId: '123456789012345',
        );

        $qrisString = $payload->toString();
        $parsed = Parser::parse($qrisString);

        $this->assertSame(QrisType::Dynamic, $parsed->type);
        $this->assertSame('50000', $parsed->amount);
        $this->assertSame('KOPI SUSU JAYA', $parsed->merchantName);
        $this->assertSame('ID.CO.QRIS.WWW', $parsed->merchantAccounts[0]->guid);
        $this->assertSame('936000123456789002', $parsed->merchantAccounts[0]->merchantId);
        $this->assertSame('123456789012345', $parsed->merchantAccounts[0]->terminalId);
    }

    public function test_generate_with_postal_code(): void
    {
        $payload = Generator::generate(
            acquirerId: 'ID.CO.QRIS.WWW',
            merchantId: '936000123456789002',
            merchantName: 'KOPI SUSU JAYA',
            merchantCity: 'JAKARTA PUSAT',
            postalCode: '10110',
        );

        $qrisString = $payload->toString();
        $parsed = Parser::parse($qrisString);

        $this->assertSame('10110', $parsed->postalCode);
    }

    public function test_generate_static_round_trip(): void
    {
        $payload = Generator::generate(
            acquirerId: 'ID.CO.QRIS.WWW',
            merchantId: '936000123456789002',
            merchantName: 'KOPI SUSU JAYA',
            merchantCity: 'JAKARTA PUSAT',
        );

        $qrisString = $payload->toString();
        $parsed = Parser::parse($qrisString);

        $this->assertSame(QrisType::Static, $parsed->type);
        $this->assertNull($parsed->amount);
        $this->assertTrue(Validator::validate($qrisString));
    }
}
