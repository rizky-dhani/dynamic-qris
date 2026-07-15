<?php

declare(strict_types=1);

namespace Da1shiq\DynamicQris\Qris;

use Da1shiq\DynamicQris\Tlv\Element;

final readonly class MerchantAccountInfo
{
    /**
     * @param string        $guid            Acquirer GUID (sub-tag 00)
     * @param string        $merchantId      Merchant ID (sub-tag 01)
     * @param string|null   $terminalId      Terminal ID (sub-tag 02)
     * @param string|null   $merchantCriteria Merchant criteria (sub-tag 03)
     * @param Element[]     $rawChildren     All raw nested TLV elements
     */
    public function __construct(
        public string $guid,
        public string $merchantId,
        public ?string $terminalId = null,
        public ?string $merchantCriteria = null,
        public ?string $tag = null,
        public array $rawChildren = [],
    ) {}

    /**
     * Build from nested TLV elements (children of tag 26-51)
     *
     * @param Element[] $children
     */
    public static function fromElements(array $children, ?string $tag = null): self
    {
        $guid = '';
        $merchantId = '';
        $terminalId = null;
        $merchantCriteria = null;

        foreach ($children as $child) {
            match ($child->tag) {
                '00' => $guid = $child->value,
                '01' => $merchantId = $child->value,
                '02' => $terminalId = $child->value,
                '03' => $merchantCriteria = $child->value,
                default => null,
            };
        }

        return new self(
            guid: $guid,
            merchantId: $merchantId,
            terminalId: $terminalId,
            merchantCriteria: $merchantCriteria,
            tag: $tag,
            rawChildren: $children,
        );
    }
}
