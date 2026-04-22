<?php

return [
    'daydispatch' => [
        'base_url' => env('DAYDISPATCH_BASE_URL'),
        'register_endpoint' => env('DAYDISPATCH_REGISTER_ENDPOINT', '/bridge/register'),
        'login_endpoint' => env('DAYDISPATCH_LOGIN_ENDPOINT', '/bridge/login'),
        'shared_key' => env('DAYDISPATCH_SHARED_KEY'),
        'timeout' => (int) env('DAYDISPATCH_TIMEOUT', 20),
        'verify_after_signup_url' => env('DAYDISPATCH_VERIFY_AFTER_SIGNUP_URL'),
    ],

    'hrportal' => [
        'base_url' => env('HRPORTAL_BASE_URL'),
        'sso_endpoint' => env('HRPORTAL_SSO_ENDPOINT', '/bridge/login'),
        'create_employee_endpoint' => env('HRPORTAL_CREATE_EMPLOYEE_ENDPOINT', '/bridge/employee/create'),
        'shared_key' => env('HRPORTAL_SHARED_KEY'),
    ],
];
