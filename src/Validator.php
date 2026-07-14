<?php

declare(strict_types=1);

namespace Da1shiq\DynamicQris;

use Da1shiq\DynamicQris\Crc\Crc16;
use Da1shiq\DynamicQris\Exception\InvalidQrisException;
use Da1shiq\DynamicQris\Tlv\Parser as TlvParser;

final class Validator
{
    /**
     * Validate a QRIS string: structure, tags, and CRC.
     *
     * @throws ValidationException (returned as bool for convenience, use validateWithErrors for details)
     */
    public static function validate(string $qris): bool
    {
        return self::validateWithErrors($qris) === [];
    }

    /**
     * Validate a QRIS string and return all errors found.
     *
     * @return array<string> Empty array = valid
     */
    public static function validateWithErrors(string $qris): array
    {
        $errors = [];

        if ($qris === '') {
            return ['Empty QRIS payload'];
        }

        // Parse TLV structure including CRC
        try {
            $elements = TlvParser::parse($qris, includeCrc: true);
        } catch (InvalidQrisException $e) {
            return ['Invalid TLV structure: ' . $e->getMessage()];
        }

        // Find tag 00 and tag 63
        $tag00 = null;
        $tag63 = null;

        foreach ($elements as $element) {
            if ($element->tag === '00') {
                $tag00 = $element;
            }
            if ($element->tag === '63') {
                $tag63 = $element;
            }
        }

        // Check tag 00
        if ($tag00 === null) {
            $errors[] = 'Missing tag 00 (Payload Format Indicator)';
        } elseif ($tag00->value !== '01') {
            $errors[] = "Invalid tag 00 value: '{$tag00->value}' (expected '01')";
        }

        // Check tag 63
        if ($tag63 === null) {
            $errors[] = 'Missing tag 63 (CRC)';
            return $errors; // Can't validate CRC without tag 63
        }

        if (strlen($tag63->value) !== 4) {
            $errors[] = "Invalid CRC length: " . strlen($tag63->value) . " (expected 4)";
            return $errors;
        }

        if (!ctype_xdigit($tag63->value)) {
            $errors[] = "Invalid CRC value: '{$tag63->value}' (not hexadecimal)";
            return $errors;
        }

        // Verify CRC
        // CRC covers everything from start through '6304' prefix, excluding the 4 CRC hex digits
        $crcPayload = substr($qris, 0, -4);
        $expectedCrc = Crc16::calculate($crcPayload);

        if (strtoupper($tag63->value) !== $expectedCrc) {
            $errors[] = "CRC mismatch: got '{$tag63->value}', expected '{$expectedCrc}'";
        }

        return $errors;
    }
}
