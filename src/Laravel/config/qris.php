<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Currency
    |--------------------------------------------------------------------------
    |
    | The default currency code for QRIS transactions.
    | '360' = Indonesian Rupiah (IDR)
    |
    */

    'default_currency' => env('QRIS_CURRENCY', '360'),

    /*
    |--------------------------------------------------------------------------
    | Default Country
    |--------------------------------------------------------------------------
    |
    | The default country code for QRIS transactions.
    |
    */

    'default_country' => env('QRIS_COUNTRY', 'ID'),

    /*
    |--------------------------------------------------------------------------
    | Default Merchant Category Code
    |--------------------------------------------------------------------------
    |
    | The default MCC for QRIS transactions.
    | '5411' = Grocery Stores, Supermarkets
    |
    */

    'default_mcc' => env('QRIS_MCC', '5411'),
];
