<?php

declare(strict_types=1);

namespace Da1shiq\DynamicQris\Qris;

use Da1shiq\DynamicQris\Enums\QrisType;
use Da1shiq\DynamicQris\Enums\TipIndicator;
use Da1shiq\DynamicQris\Exception\InvalidQrisException;
use Da1shiq\DynamicQris\Tlv\Element;
use Da1shiq\DynamicQris\Tlv\Parser as TlvParser;

final class Parser
{
    /**
     * Parse a QRIS string into a Payload domain object.
     *
     * @throws InvalidQrisException
     */
    public static function parse(string $qris): Payload
    {
        $elements = TlvParser::parse($qris, includeCrc: true);

        $type = QrisType::Static;
        $merchantName = '';
        $merchantCity = '';
        $currency = '360';
        $amount = null;
        $tipIndicator = null;
        $tipFixed = null;
        $tipPercentage = null;
        $countryCode = 'ID';
        $merchantCategoryCode = '5411';
        $postalCode = null;
        $merchantAccounts = [];
        $additionalData = [];
        $crc = '';

        foreach ($elements as $element) {
            match ($element->tag) {
                '00' => null, // Payload format — skip
                '01' => $type = $element->value === QrisType::Dynamic->value
                    ? QrisType::Dynamic
                    : QrisType::Static,
                '26', '27', '28', '29', '30', '31', '32', '33', '34', '35',
                '36', '37', '38', '39', '40', '41', '42', '43', '44', '45',
                '46', '47', '48', '49', '50', '51' => $merchantAccounts[] = MerchantAccountInfo::fromElements(
                    $element->children ?? [], tag: $element->tag
                ),
                '52' => $merchantCategoryCode = $element->value,
                '53' => $currency = $element->value,
                '54' => $amount = $element->value,
                '55' => $tipIndicator = TipIndicator::tryFrom($element->value),
                '56' => $tipFixed = $element->value,
                '57' => $tipPercentage = $element->value,
                '58' => $countryCode = $element->value,
                '59' => $merchantName = $element->value,
                '60' => $merchantCity = $element->value,
                '61' => $postalCode = $element->value,
                '62' => $additionalData = $element->children ?? [],
                '63' => $crc = $element->value,
                default => $element,
            };
        }

        $payload = new Payload(
            type: $type,
            merchantName: $merchantName,
            merchantCity: $merchantCity,
            currency: $currency,
            amount: $amount,
            tipIndicator: $tipIndicator,
            tipFixed: $tipFixed,
            tipPercentage: $tipPercentage,
            countryCode: $countryCode,
            merchantCategoryCode: $merchantCategoryCode,
            postalCode: $postalCode,
            merchantAccounts: $merchantAccounts,
            additionalData: $additionalData,
            crc: $crc,
        );

        // Store unmapped elements
        $payload->rawElements = array_filter(
            $elements,
            fn(Element $e) => !in_array($e->tag, [
                '00', '01', '26', '27', '28', '29', '30', '31', '32', '33', '34', '35',
                '36', '37', '38', '39', '40', '41', '42', '43', '44', '45', '46', '47',
                '48', '49', '50', '51', '52', '53', '54', '55', '56', '57', '58', '59',
                '60', '61', '62', '63',
            ], true)
        );

        return $payload;
    }
}
