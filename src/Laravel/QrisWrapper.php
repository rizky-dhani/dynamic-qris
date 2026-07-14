<?php

declare(strict_types=1);

namespace Da1shiq\DynamicQris\Laravel;

use Da1shiq\DynamicQris\Converter;
use Da1shiq\DynamicQris\Enums\FeeType;
use Da1shiq\DynamicQris\Generator;
use Da1shiq\DynamicQris\Qris\Payload;
use Da1shiq\DynamicQris\Validator;

class QrisWrapper
{
    public function toDynamic(
        string $staticQris,
        float $amount,
        ?FeeType $feeType = null,
        ?float $feeValue = null,
    ): Payload {
        return Converter::toDynamic($staticQris, $amount, $feeType, $feeValue);
    }

    public function toDynamicString(
        string $staticQris,
        float $amount,
        ?FeeType $feeType = null,
        ?float $feeValue = null,
    ): string {
        return Converter::toDynamicString($staticQris, $amount, $feeType, $feeValue);
    }

    public function validate(string $qris): bool
    {
        return Validator::validate($qris);
    }

    public function validateWithErrors(string $qris): array
    {
        return Validator::validateWithErrors($qris);
    }

    public function generate(
        string $acquirerId,
        string $merchantId,
        string $merchantName,
        string $merchantCity,
        ?float $amount = null,
        ?string $terminalId = null,
        string $mcc = '5411',
        string $currency = '360',
        string $countryCode = 'ID',
        ?string $postalCode = null,
        ?FeeType $feeType = null,
        ?float $feeValue = null,
    ): Payload {
        return Generator::generate(
            $acquirerId, $merchantId, $merchantName, $merchantCity,
            $amount, $terminalId, $mcc, $currency, $countryCode,
            $postalCode, $feeType, $feeValue,
        );
    }
}
