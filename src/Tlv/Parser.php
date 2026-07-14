<?php

declare(strict_types=1);

namespace Da1shiq\DynamicQris\Tlv;

use Da1shiq\DynamicQris\Exception\InvalidQrisException;

final class Parser
{
    /**
     * Tags that contain nested TLV data
     */
    private const NESTED_TAGS = ['26', '27', '28', '29', '30', '31', '32', '33', '34', '35', '36', '37', '38', '39', '40', '41', '42', '43', '44', '45', '46', '47', '48', '49', '50', '51', '62'];

    /**
     * Parse a TLV string into Element objects.
     *
     * @param string $payload   Raw TLV string
     * @param bool   $includeCrc Whether to include tag 63 (CRC) in result
     * @return Element[]
     * @throws InvalidQrisException
     */
    public static function parse(string $payload, bool $includeCrc = false): array
    {
        if ($payload === '') {
            throw new InvalidQrisException('Empty QRIS payload');
        }

        $elements = [];
        $pos = 0;
        $len = strlen($payload);

        while ($pos < $len) {
            // Need at least 4 chars for tag + length
            if ($pos + 4 > $len) {
                throw new InvalidQrisException(
                    "Truncated TLV at position {$pos}: insufficient data for tag+length"
                );
            }

            $tag = substr($payload, $pos, 2);
            $pos += 2;

            $lengthStr = substr($payload, $pos, 2);
            $pos += 2;

            if (!ctype_digit($lengthStr)) {
                $posDisplay = $pos - 2;
                throw new InvalidQrisException(
                    "Invalid length at position {$posDisplay}: '{$lengthStr}' is not numeric"
                );
            }

            $valueLength = (int) $lengthStr;

            // Don't try to read past end of string
            if ($pos + $valueLength > $len) {
                throw new InvalidQrisException(
                    "Truncated TLV at tag {$tag}: expected {$valueLength} chars but only " . ($len - $pos) . " remaining"
                );
            }

            $value = substr($payload, $pos, $valueLength);
            $pos += $valueLength;

            // Skip CRC tag unless requested
            if ($tag === '63' && !$includeCrc) {
                break;
            }

            // Recurse into nested TLV (merchant account info tags 26-51 and additional data tag 62)
            $children = null;
            if (in_array($tag, self::NESTED_TAGS, true)) {
                $children = self::parse($value, false);
            }

            $elements[] = new Element($tag, $value, $children);
        }

        return $elements;
    }
}
