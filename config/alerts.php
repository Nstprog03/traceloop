<?php

return [
    // Only emit conflicts at/above this level
    'min_severity' => env('ALERTS_MIN_SEVERITY', 'high'),

    // Deduplicate same conflict for this long
    'dedup_window_sec' => env('ALERTS_DEDUP_WINDOW_SEC', 1800), // 30m

    // After an acknowledgement, suppress repeats for this long
    'post_ack_snooze_hr' => env('ALERTS_POST_ACK_SNOOZE_HR', 6),

    // One-tap demo switch
    'quiet_mode' => env('ALERTS_QUIET_MODE', false),
];
