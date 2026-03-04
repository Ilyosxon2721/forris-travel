<?php

return [

    'usd_to_uzs_rate' => (int) env('USD_TO_UZS_RATE', 12800),

    'click' => [
        'merchant_id'      => env('CLICK_MERCHANT_ID'),
        'service_id'       => env('CLICK_SERVICE_ID'),
        'secret_key'       => env('CLICK_SECRET_KEY'),
        'merchant_user_id' => env('CLICK_MERCHANT_USER_ID'),
        'return_url'       => env('CLICK_RETURN_URL', env('APP_URL') . '/payment/return'),
        'checkout_url'     => 'https://my.click.uz/services/pay',
    ],

    'payme' => [
        'merchant_id' => env('PAYME_MERCHANT_ID'),
        'secret_key'  => env('PAYME_TEST_MODE', true)
            ? env('PAYME_TEST_SECRET_KEY')
            : env('PAYME_SECRET_KEY'),
        'test_mode'   => env('PAYME_TEST_MODE', true),
        'checkout_url' => env('PAYME_TEST_MODE', true)
            ? 'https://checkout.paycom.uz'
            : 'https://checkout.paycom.uz',
    ],

];
