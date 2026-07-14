<?php

declare(strict_types=1);

namespace Da1shiq\DynamicQris\Laravel;

use Da1shiq\DynamicQris\Converter;
use Da1shiq\DynamicQris\Enums\FeeType;
use Da1shiq\DynamicQris\Generator;
use Da1shiq\DynamicQris\Validator;
use Illuminate\Support\Facades\Facade;

/**
 * @method static \Da1shiq\DynamicQris\Qris\Payload toDynamic(string $staticQris, float $amount, ?FeeType $feeType = null, ?float $feeValue = null)
 * @method static string toDynamicString(string $staticQris, float $amount, ?FeeType $feeType = null, ?float $feeValue = null)
 * @method static bool validate(string $qris)
 * @method static array validateWithErrors(string $qris)
 * @method static \Da1shiq\DynamicQris\Qris\Payload generate(string $acquirerId, string $merchantId, string $merchantName, string $merchantCity, ?float $amount = null, ?string $terminalId = null, string $mcc = '5411', string $currency = '360', string $countryCode = 'ID', ?string $postalCode = null, ?FeeType $feeType = null, ?float $feeValue = null)
 *
 * @see \Da1shiq\DynamicQris\Laravel\QrisWrapper
 */
class QrisFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return QrisWrapper::class;
    }
}
