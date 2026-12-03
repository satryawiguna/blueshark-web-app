<?php
return [
    'login_redirect_to' => env('IDS_LOGIN_REDIRECT_TO', '/'),
    'host' => env('IDS_HOST', null),
    'udid' => env('IDS_UDID', 'ids-login'),
    // Password grant
    'password_grant' => [
        'client_id' => env('IDS_PASSWORD_CLIENT_ID', null),
        'secret' => env('IDS_PASSWORD_SECRET', null)
    ],

    'is_multi_tenant' => env('IDS_IS_MULTI_TENANT', false),

    // Client credentials
    'client_credentials' => [
        'client_id' => env('IDS_CLIENT_CREDENTIAL_CLIENT_ID', null),
        'secret' => env('IDS_CLIENT_CREDENTIAL_SECRET', null),
    ],

    'qr_login' => [
        'qr_redirect_id' => env('IDS_QR_REDIRECT_ID', null),
        'qr_redirect_url' => env('IDS_QR_REDIRECT_URL', null)
    ],

    // if == true, only user stored in database will be able to login
    // if == false, all user will be able to login through IDS
    // if user doesnt exist in database, it will be created for first time sign in
    'restricted' => env('IDS_LOGIN_RESTRICTED', false),

    // if true, if IDS failed, then will attempt to login using local database
    // if false, if IDS failed, then show an error IDS error (credential not found).
    'allow_local_auth' => env('IDS_LOGIN_ALLOW_LOCAL_AUTH', true),

    'user_model' => "IDS\\Login\\Models\\User",

    'callbacks' => [
        // Route name
        // 'login_failed' => 'local.login',
        'login_failed' => null
    ],

    'attributes' => [
        'ids_id' => 'ids_id'
    ],

    'project_name' => 'IDS Login',
    'project_title' => 'IDS Login',

    'migrate_vplus_ids' => env('MIGRATE_VPLUS_ID', false),
    'username_field' => 'username',
    'email_field' => 'email',
    'phone_field' => 'phone_no',
    'password_field_new_field' => 'password',

    'split_phone_with_country_code' => env('IDS_SPLIT_PHONE_WITH_COUNTRY_CODE', false),

    'logo_path' => 'images/logo.png',
    'ids_auth_page' => [
        'ids_login_page' => 'ids.auth.login',
        'ids_register_page' => 'ids.auth.register',
        'ids_submit_otp' => 'ids.auth.submit_otp',
        'ids_reset_password_page' => 'ids.auth.reset-password.request-password',

        'settings' => [
            'is_protected' => true,
            'middleware' => ['auth'],
        ],
        'auth_logo' => 'blueshark-login-logo-blue.png',
        'auth_show_logo' => true,
        'auth_logo_width' => '30',
        'auth_logo_height' => '100',
        'auth_background_image' => '',
        'auth_title1' => null,
        'auth_title2' => null,
        'auth_subtitle' => null,
        'auth_background_color' => '#0b0506',
        'auth_color_theme' => '#1592E9',
        'button_color_label' => '#ffffff',
        'auth_primary_text_color' => '#ffffff',
        'auth_secondary_text_color' => '#464647',
        'auth_form_dark_mode' => true,
        'auth_header_alignment' => 'left',
        'auth_qr_horizontal_alignment' => 'center',
        'auth_qr_vertical_alignment' => 'center',
        'auth_qr_box_color' => '#ffffff',
        'auth_qr_background_type' => 'image',
        'auth_qr_background_default' => 'bg-gradient-to-tr from-[#741F4C]/15 from-10% to-[#2D8ACA]/15 to-80% ',
        'auth_qr_background_color' => '#ffffff',
        'auth_qr_background_image' => 'blueshark-login.png',
        'forgot_password_title1' => '',
        'forgot_password_title2' => '',
    ],
    'ids_my_account_page' => [
        'my_account_background_image' => '',
        'my_account_title' => 'My Account',
        'my_account_subtitle' => 'Manage your account',
        'my_account_background_color' => '#006bed',
        'my_account_color_theme' => '#cd4f12',
        'button_color_label' => '#fff',
    ],

    'features' => [
        'vkad' => [
            'enabled' => env('IDS_VKAD_ENABLED', false),
            'url' => env('IDS_VKAD_URL', null),
        ],
    ]
];
