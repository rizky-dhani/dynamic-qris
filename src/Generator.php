<?php

declare(strict_types=1);

namespace Da1shiq\DynamicQris;

use Da1shiq\DynamicQris\Enums\FeeType;
use Da1shiq\DynamicQris\Enums\QrisType;
use Da1shiq\DynamicQris\Enums\TipIndicator;
use Da1shiq\DynamicQris\Qris\MerchantAccountInfo;
use Da1shiq\DynamicQris\Qris\Payload;

final class Generator
{
    /**
     * Generate a QRIS payload from merchant data.
     *
     * @param string         $acquirerId   Acquirer GUID (e.g., 'ID.CO.QRIS.WWW')
     * @param string         $merchantId   Merchant ID
     * @param string         $merchantName Merchant name
     * @param string         $merchantCity Merchant city
     * @param float|null     $amount       Amount (if provided, generates dynamic QRIS)
     * @param string|null    $terminalId   Terminal ID (optional)
     * @param string         $mcc          Merchant Category Code
     * @param string         $currency     Currency code (default: '360' for IDR)
     * @param string         $countryCode  Country code (default: 'ID')
     * @param string|null    $postalCode   Postal code (optional)
     * @param FeeType|null   $feeType      Fee type (Fixed or Percentage)
     * @param float|null     $feeValue     Fee amount (required if $feeType is set)
     */
    public static function generate(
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
        $type = $amount !== null ? QrisType::Dynamic : QrisType::Static;

        $account = new MerchantAccountInfo(
            guid: $acquirerId,
            merchantId: $merchantId,
            terminalId: $terminalId,
        );

        $payload = new Payload(
            type: $type,
            merchantName: $merchantName,
            merchantCity: $merchantCity,
            currency: $currency,
            amount: $amount !== null ? self::formatAmount($amount) : null,
            countryCode: $countryCode,
            merchantCategoryCode: $mcc,
            postalCode: $postalCode,
            merchantAccounts: [$account],
        );

        // Set fee info for dynamic QRIS
        if ($type === QrisType::Dynamic && $feeType !== null && $feeValue !== null) {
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

    private static function formatAmount(float $amount): string
    {
        if ($amount === (int) $amount) {
            return (string) (int) $amount;
        }

        return (string) $amount;
    }
}
