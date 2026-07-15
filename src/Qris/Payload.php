<?php

declare(strict_types=1);

namespace Da1shiq\DynamicQris\Qris;

use Da1shiq\DynamicQris\Crc\Crc16;
use Da1shiq\DynamicQris\Enums\FeeType;
use Da1shiq\DynamicQris\Enums\QrisType;
use Da1shiq\DynamicQris\Enums\TipIndicator;
use Da1shiq\DynamicQris\Exception\InvalidQrisException;
use Da1shiq\DynamicQris\Tlv\Element;
use Da1shiq\DynamicQris\Tlv\Serializer;

final class Payload
{
    /** @var Element[] Additional raw elements (tags not explicitly mapped) */
    public array $rawElements = [];

    public function __construct(
        public QrisType $type,
        public string $merchantName,
        public string $merchantCity,
        public string $currency = '360',
        public ?string $amount = null,
        public ?TipIndicator $tipIndicator = null,
        public ?string $tipFixed = null,
        public ?string $tipPercentage = null,
        public string $countryCode = 'ID',
        public string $merchantCategoryCode = '5411',
        public ?string $postalCode = null,
        public array $merchantAccounts = [],
        public array $additionalData = [],
        public string $crc = '',
    ) {}

    /**
     * Reconstruct the full QRIS string from current state.
     */
    public function toString(): string
    {
        $elements = $this->buildElements();
        $serialized = Serializer::serialize($elements);
        $crcData = $serialized . '6304';
        $crc = Crc16::calculate($crcData);

        return $serialized . '6304' . $crc;
    }

    /**
     * Build Element array from current properties.
     *
     * @return Element[]
     */
    private function buildElements(): array
    {
        $elements = [];

        // Tag 00: Payload Format Indicator
        $elements[] = new Element('00', '01');

        // Tag 01: Point of Initiation Method
        $elements[] = new Element('01', $this->type->value);

        // Tags 26-51: Merchant Account Info
        foreach ($this->merchantAccounts as $account) {
            $accountElements = $this->buildMerchantAccountElements($account);
            $accountValue = Serializer::serialize($accountElements);
            $elements[] = new Element($account->tag ?? '26', $accountValue, $accountElements);
        }

        // Tag 52: Merchant Category Code
        $elements[] = new Element('52', $this->merchantCategoryCode);

        // Tag 53: Transaction Currency
        $elements[] = new Element('53', $this->currency);

        // Tag 54: Transaction Amount (dynamic only)
        if ($this->type === QrisType::Dynamic && $this->amount !== null) {
            $elements[] = new Element('54', $this->amount);
        }

        // Tag 55: Tip/Convenience Indicator (dynamic only)
        if ($this->type === QrisType::Dynamic && $this->tipIndicator !== null) {
            $elements[] = new Element('55', $this->tipIndicator->value);

            // Tag 56: Value of Convenience Fee Fixed
            if ($this->tipIndicator === TipIndicator::Fixed && $this->tipFixed !== null) {
                $elements[] = new Element('56', $this->tipFixed);
            }

            // Tag 57: Value of Convenience Fee Percentage
            if ($this->tipIndicator === TipIndicator::Percentage && $this->tipPercentage !== null) {
                $elements[] = new Element('57', $this->tipPercentage);
            }
        }

        // Tag 58: Country Code
        $elements[] = new Element('58', $this->countryCode);

        // Tag 59: Merchant Name
        $elements[] = new Element('59', $this->merchantName);

        // Tag 60: Merchant City
        $elements[] = new Element('60', $this->merchantCity);

        // Tag 61: Postal Code (optional)
        if ($this->postalCode !== null) {
            $elements[] = new Element('61', $this->postalCode);
        }

        // Tags 62: Additional Data (nested)
        if ($this->additionalData !== []) {
            $additionalValue = Serializer::serialize($this->additionalData);
            $elements[] = new Element('62', $additionalValue, $this->additionalData);
        }

        return $elements;
    }

    /**
     * Build TLV elements for a merchant account info.
     *
     * @return Element[]
     */
    private function buildMerchantAccountElements(MerchantAccountInfo $account): array
    {
        $elements = [];
        $elements[] = new Element('00', $account->guid);
        if ($account->merchantId !== '') {
            $elements[] = new Element('01', $account->merchantId);
        }

        if ($account->terminalId !== null) {
            $elements[] = new Element('02', $account->terminalId);
        }

        if ($account->merchantCriteria !== null) {
            $elements[] = new Element('03', $account->merchantCriteria);
        }

        return $elements;
    }
}
