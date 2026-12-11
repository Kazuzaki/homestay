<?php
return [
    'tmn_code' => env('VNPAY_TMN_CODE', ''),
    'hash_secret' => env('VNPAY_HASH_SECRET', ''),
    'url' => env('VNPAY_URL', 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html'),
    'return_url' => env('VNPAY_RETURN_URL', 'http://localhost:8000/api/v1/payment/vnpay-return'),
    'ipn_url' => env('VNPAY_IPN_URL', 'http://localhost:8000/api/v1/payment/vnpay-ipn'),
];