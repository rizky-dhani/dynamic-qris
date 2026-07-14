<?php

declare(strict_types=1);

namespace Da1shiq\DynamicQris\Tests\Unit\Tlv;

use Da1shiq\DynamicQris\Exception\InvalidQrisException;
use Da1shiq\DynamicQris\Tlv\Parser;
use Da1shiq\DynamicQris\Tlv\Element;
use Da1shiq\DynamicQris\Tests\TestCase;

class ParserTest extends TestCase
{
    public function test_parse_simple_tlv(): void
    {
        // Tag 00, length 02, value "01"
        $elements = Parser::parse('000201');

        $this->assertCount(1, $elements);
        $this->assertSame('00', $elements[0]->tag);
        $this->assertSame('01', $elements[0]->value);
        $this->assertFalse($elements[0]->isNested());
    }

    public function test_parse_multiple_tags(): void
    {
        // Tag 00="01", Tag 01="11", Tag 58="ID"
        $elements = Parser::parse('0002010102115802ID');

        $this->assertCount(3, $elements);
        $this->assertSame('00', $elements[0]->tag);
        $this->assertSame('01', $elements[0]->value);
        $this->assertSame('01', $elements[1]->tag);
        $this->assertSame('11', $elements[1]->value);
        $this->assertSame('58', $elements[2]->tag);
        $this->assertSame('ID', $elements[2]->value);
    }

    public function test_parse_nested_tlv(): void
    {
        // Tag 26 with nested: sub-tag 00="ID.CO.QRIS.WWW", sub-tag 01="123456"
        $nested = '0014ID.CO.QRIS.WWW0106123456';
        $payload = '000201010211' . '26' . str_pad((string) strlen($nested), 2, '0', STR_PAD_LEFT) . $nested;

        $elements = Parser::parse($payload);

        $this->assertCount(3, $elements);
        $this->assertSame('26', $elements[2]->tag);
        $this->assertTrue($elements[2]->isNested());
        $this->assertCount(2, $elements[2]->children);
        $this->assertSame('00', $elements[2]->children[0]->tag);
        $this->assertSame('ID.CO.QRIS.WWW', $elements[2]->children[0]->value);
        $this->assertSame('01', $elements[2]->children[1]->tag);
        $this->assertSame('123456', $elements[2]->children[1]->value);
    }

    public function test_parse_excludes_crc_by_default(): void
    {
        $elements = Parser::parse('0002010102116304ABCD');

        // Should stop before tag 63
        $this->assertCount(2, $elements);
        $this->assertSame('01', $elements[1]->tag);
    }

    public function test_parse_includes_crc_when_requested(): void
    {
        $elements = Parser::parse('0002010102116304ABCD', includeCrc: true);

        $this->assertCount(3, $elements);
        $this->assertSame('63', $elements[2]->tag);
        $this->assertSame('ABCD', $elements[2]->value);
    }

    public function test_parse_empty_string_throws(): void
    {
        $this->expectException(InvalidQrisException::class);
        Parser::parse('');
    }

    public function test_parse_truncated_input_throws(): void
    {
        $this->expectException(InvalidQrisException::class);
        Parser::parse('000'); // Only 3 chars, need at least 4 for tag+length
    }

    public function test_parse_non_numeric_length_throws(): void
    {
        $this->expectException(InvalidQrisException::class);
        Parser::parse('00XX01'); // Length "XX" is not numeric
    }

    public function test_parse_length_exceeds_remaining_throws(): void
    {
        $this->expectException(InvalidQrisException::class);
        Parser::parse('0005AB'); // Tag 00, length 05, but only 2 chars of value
    }

    public function test_parse_real_world_static_qris(): void
    {
        $elements = Parser::parse(self::STATIC_QRIS);

        // Should parse all tags except CRC
        $tags = array_map(fn(Element $e) => $e->tag, $elements);
        $this->assertContains('00', $tags);
        $this->assertContains('01', $tags);
        $this->assertContains('26', $tags);
        $this->assertContains('52', $tags);
        $this->assertContains('53', $tags);
        $this->assertContains('58', $tags);
        $this->assertContains('59', $tags);
        $this->assertContains('60', $tags);
        $this->assertNotContains('63', $tags); // CRC excluded
    }
}
