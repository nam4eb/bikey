<?php

return [
    'vietqr' => [
        // Example: 'VCB' for Vietcombank, 'TPB' for TPBank... See vietqr.io docs for bank codes
        'bank' => env('VIETQR_BANK', 'VCB'),
        'account_no' => env('VIETQR_ACCOUNT_NO', ''),
        'account_name' => env('VIETQR_ACCOUNT_NAME', ''),
        // 'compact' | 'qr_only' | 'print' ...
        'template' => env('VIETQR_TEMPLATE', 'compact'),
    ],

    // Official gateways (fill env to enable signature verification)
    'vnpay' => [
        'tmn_code' => env('VNP_TMN_CODE'),
        'hash_secret' => env('VNP_HASH_SECRET'),
    ],
    'momo' => [
        'partner_code' => env('MOMO_PARTNER_CODE'),
        'access_key' => env('MOMO_ACCESS_KEY'),
        'secret_key' => env('MOMO_SECRET_KEY'),
    ],
    'zalopay' => [
        'app_id' => env('ZLP_APP_ID'),
        'key1' => env('ZLP_KEY1'),
    ],
];

