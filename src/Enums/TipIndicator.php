<?php

declare(strict_types=1);

namespace Da1shiq\DynamicQris\Enums;

/**
 * QRIS Tip Indicator (Tag 55)
 */
enum TipIndicator: string
{
    case Prompt = '01';
    case Fixed = '02';
    case Percentage = '03';
}
