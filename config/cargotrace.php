<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Delay Threshold Configuration (Hours)
    |--------------------------------------------------------------------------
    |
    | Configurable SLA tolerance thresholds for deterministic delay severity
    | classification in EtaService::calculateDelay().
    |
    | Default rules:
    | - <= grace_hours: On Time (NONE)
    | - > grace_hours to <= low_max_hours: LOW (default 0-6 hours)
    | - > low_max_hours to <= medium_max_hours: MEDIUM (default >6-24 hours)
    | - > medium_max_hours: HIGH (default >24 hours)
    |
    */
    'delay_thresholds' => [
        'grace_hours' => (int) env('CARGOTRACE_DELAY_GRACE_HOURS', 0),
        'low_max_hours' => (int) env('CARGOTRACE_DELAY_LOW_HOURS', 6),
        'medium_max_hours' => (int) env('CARGOTRACE_DELAY_MEDIUM_HOURS', 24),
    ],
];
