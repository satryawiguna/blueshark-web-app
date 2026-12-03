<?php

return [
    'host' => env('WALLET_HOST', 'https://wallet.dev.blueshark.my'),
    'client_id' => env('WALLET_CLIENT_ID'),
    'client_secret' => env('WALLET_CLIENT_SECRET'),
    'merchant_id' => env('WALLET_MERCHANT_ID', 2),
];
