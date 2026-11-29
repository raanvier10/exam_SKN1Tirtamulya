<?php

return [
    'school_lat' => (float) env('EXAM_SCHOOL_LAT', -6.3400545),
    'school_lng' => (float) env('EXAM_SCHOOL_LNG', 107.4686982),
    'max_radius' => (int) env('EXAM_MAX_RADIUS', 600),
    'app_secret' => env('EXAM_APP_SECRET', 'ExaSatryaMini2026!SecretKey'),
];

