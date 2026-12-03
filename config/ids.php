<?php

return [

    'host' => env('IDS_HOST', 'https://ids1.dev.myvplus.id'),
    'client_id' => env('IDS_CLIENT_CREDENTIAL_CLIENT_ID', 32),
    'client_secret' => env('IDS_CLIENT_CREDENTIAL_SECRET'),
    'password_client_id' => env('IDS_PASSWORD_CLIENT_ID', 33),
    'password_client_secret' => env('IDS_PASSWORD_SECRET'),
    'qr_redirect_id' => env('IDS_QR_ID', 16),

    'central_client_id' => env('CENTRAL_IDS_CLIENT_ID', 138),
    'central_client_secret' => env('CENTRAL_IDS_CLIENT_SECRET'),
    'central_password_client_id' => env('CENTRAL_IDS_PASSWORD_CLIENT_ID', 139),
    'central_password_client_secret' => env('CENTRAL_IDS_PASSWORD_CLIENT_SECRET'),
    'central_qr_redirect_id' => env('CENTRAL_IDS_QR_ID', 70),
    'central_cc' => env('CENTRAL_CC'),

];
