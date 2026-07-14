<?php

declare(strict_types=1);

namespace Da1shiq\DynamicQris\Tests\Unit\Tlv;

use Da1shiq\DynamicQris\Tlv\Element;
use Da1shiq\DynamicQris\Tlv\Parser;
use Da1shiq\DynamicQris\Tlv\Serializer;
use Da1shiq\DynamicQris\Tests\TestCase;

class SerializerTest extends TestCase
{
    public function test_serialize_simple_elements(): void
    {
        $elements = [
            new Element('00', '01'),
            new Element('01', '11'),
        ];

        $result = Serializer::serialize($elements);

        $this->assertSame('000201010211', $result);
    }

    public function test_serialize_pads_length(): void
    {
        $elements = [
            new Element('58', 'ID'),  // length 2 → "02"
            new Element('59', 'KOPI SUSU'),  // length 9 → "09"
        ];

        $result = Serializer::serialize($elements);

        $this->assertSame('5802ID5909KOPI SUSU', $result);
    }

    public function test_serialize_nested_elements(): void
    {
        $children = [
            new Element('00', 'ID.CO.QRIS.WWW'),
            new Element('01', '123456'),
        ];

        $elements = [
            new Element('26', '', $children),
        ];

        $result = Serializer::serialize($elements);

        // Tag 26 + length of nested + nested value
        $nestedValue = '0014ID.CO.QRIS.WWW0106123456';
        $expected = '26' . str_pad((string) strlen($nestedValue), 2, '0', STR_PAD_LEFT) . $nestedValue;

        $this->assertSame($expected, $result);
    }

    public function test_round_trip_parse_serialize(): void
    {
        // Parse a real QRIS (without CRC), then serialize back
        $payload = substr(self::STATIC_QRIS, 0, -8); // Remove "6304ABCD"

        $elements = Parser::parse($payload);
        $serialized = Serializer::serialize($elements);

        $this->assertSame($payload, $serialized);
    }
}
