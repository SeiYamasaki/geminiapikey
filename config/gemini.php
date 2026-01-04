<?php

return [
    'base_url' => env('GEMINI_API_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta'),
    'test_model' => env('GEMINI_TEST_MODEL', 'gemini-2.5-flash'),
    'timeout_sec' => (int) env('GEMINI_HTTP_TIMEOUT', 15),
];
