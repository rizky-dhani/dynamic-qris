<?php

declare(strict_types=1);

namespace Da1shiq\DynamicQris\Tlv;

final readonly class Element
{
    /**
     * @param string $tag   Two-digit EMVCo tag
     * @param string $value Raw value (not length-prefixed)
     * @param array<Element>|null $children Nested TLV elements (for tags 26-51, 62)
     */
    public function __construct(
        public string $tag,
        public string $value,
        public ?array $children = null,
    ) {}

    public function length(): int
    {
        return strlen($this->value);
    }

    public function isNested(): bool
    {
        return $this->children !== null;
    }
}
