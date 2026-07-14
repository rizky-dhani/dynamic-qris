<?php

declare(strict_types=1);

namespace Da1shiq\DynamicQris\Tlv;

final class Serializer
{
    /**
     * Serialize Element[] back to a TLV string (without CRC).
     *
     * @param Element[] $elements
     */
    public static function serialize(array $elements): string
    {
        $result = '';

        foreach ($elements as $element) {
            $value = $element->isNested()
                ? self::serialize($element->children)
                : $element->value;

            $result .= $element->tag
                . str_pad((string) strlen($value), 2, '0', STR_PAD_LEFT)
                . $value;
        }

        return $result;
    }
}
