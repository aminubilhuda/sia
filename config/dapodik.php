<?php

return [
    'base_url' => env('DAPODIK_BASE_URL', 'http://192.168.11.207:5774/WebService'),
    'api_key' => env('DAPODIK_API_KEY', ''),
    'npsn' => env('DAPODIK_NPSN', ''),
    'timeout' => (int) env('DAPODIK_TIMEOUT', 30),
    'retry' => (int) env('DAPODIK_RETRY', 3),
    'rate_limit_per_minute' => (int) env('DAPODIK_RATE_LIMIT', 30),
];
