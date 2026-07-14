<?php

declare(strict_types=1);

namespace Da1shiq\DynamicQris;

use Da1shiq\DynamicQris\Enums\FeeType;
use Da1shiq\DynamicQris\Enums\QrisType;
use Da1shiq\DynamicQris\Enums\TipIndicator;
use Da1shiq\DynamicQris\Exception\InvalidQrisException;
use Da1shiq\DynamicQris\Qris\Payload;
use Da1shiq\DynamicQris\Qris\Parser;

final class Converter
{
    /**
     * Convert a static QRIS string to a dynamic QRIS payload.
     *
     * @param string         $staticQris The static QRIS string
     * @param float          $amount     Transaction amount (must be > 0)
     * @param FeeType|null   $feeType    Fee type (Fixed or Percentage)
     * @param float|null     $feeValue   Fee amount (required if $feeType is set)
     *
     * @throws InvalidQrisException If QRIS is already dynamic or amount <= 0
     */
    public static function toDynamic(
        string $staticQris,
        float $amount,
        ?FeeType $feeType = null,
        ?float $feeValue = null,
    ): Payload {
        if ($amount <= 0) {
            throw new InvalidQrisException('Amount must be greater than zero');
        }

        $payload = Parser::parse($staticQris);

        if ($payload->type === QrisType::Dynamic) {
            throw new InvalidQrisException('QRIS is already dynamic');
        }

        $payload->type = QrisType::Dynamic;
        $payload->amount = self::formatAmount($amount);

        if ($feeType !== null && $feeValue !== null) {
            $payload->tipIndicator = match ($feeType) {
                FeeType::Fixed => TipIndicator::Fixed,
                FeeType::Percentage => TipIndicator::Percentage,
            };

            if ($feeType === FeeType::Fixed) {
                $payload->tipFixed = self::formatAmount($feeValue);
            } else {
                $payload->tipPercentage = self::formatAmount($feeValue);
            }
        }

        return $payload;
    }

    /**
     * Convert a static QRIS string to a dynamic QRIS string.
     */
    public static function toDynamicString(
        string $staticQris,
        float $amount,
        ?FeeType $feeType = null,
        ?float $feeValue = null,
    ): string {
        return self::toDynamic($staticQris, $amount, $feeType, $feeValue)->toString();
    }

    /**
     * Format amount: whole numbers without decimals, decimals preserved.
     */
    private static function formatAmount(float $amount): string
    {
        if ($amount === (int) $amount) {
            return (string) (int) $amount;
        }

        return (string) $amount;
    }
}
