<?php

declare(strict_types=1);

namespace Da1shiq\DynamicQris\Crc;

/**
 * CRC-16/CCITT-FALSE
 * Poly: 0x1021, Init: 0xFFFF, RefIn: false, RefOut: false, XorOut: 0x0000
 */
final class Crc16
{
    private const POLY = 0x1021;
    private const INIT = 0xFFFF;

    /**
     * Calculate CRC-16/CCITT-FALSE over $data, return uppercase 4-char hex.
     */
    public static function calculate(string $data): string
    {
        $crc = self::INIT;

        for ($i = 0, $len = strlen($data); $i < $len; $i++) {
            $crc ^= ord($data[$i]) << 8;

            for ($j = 0; $j < 8; $j++) {
                $crc = ($crc & 0x8000)
                    ? ($crc << 1) ^ self::POLY
                    : $crc << 1;
                $crc &= 0xFFFF;
            }
        }

        return strtoupper(str_pad(dechex($crc), 4, '0', STR_PAD_LEFT));
    }
}
