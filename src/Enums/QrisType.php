<?php

declare(strict_types=1);

namespace Da1shiq\DynamicQris\Enums;

/**
 * EMVCo Point of Initiation Method
 * '11' = Static (reusable)
 * '12' = Dynamic (single-use)
 */
enum QrisType: string
{
    case Static = '11';
    case Dynamic = '12';
}
