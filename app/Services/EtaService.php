<?php

namespace App\Services;

use Carbon\Carbon;
use Carbon\CarbonInterface;

class EtaService
{
    /**
     * Calculate shipment delay using configurable thresholds in config/cargotrace.php.
     */
    public function calculateDelay(
        CarbonInterface|string $expectedArrival,
        CarbonInterface|string $estimatedArrival
    ): array {
        $expected = $expectedArrival instanceof CarbonInterface ? $expectedArrival : Carbon::parse($expectedArrival);
        $estimated = $estimatedArrival instanceof CarbonInterface ? $estimatedArrival : Carbon::parse($estimatedArrival);

        $hasConfig = function_exists('app') && app()->bound('config');
        $graceHours = $hasConfig ? (int) config('cargotrace.delay_thresholds.grace_hours', 0) : 0;
        $lowMaxHours = $hasConfig ? (int) config('cargotrace.delay_thresholds.low_max_hours', 6) : 6;
        $mediumMaxHours = $hasConfig ? (int) config('cargotrace.delay_thresholds.medium_max_hours', 24) : 24;

        $thresholds = [
            'grace_hours' => $graceHours,
            'low_max_hours' => $lowMaxHours,
            'medium_max_hours' => $mediumMaxHours,
        ];

        if ($estimated->gt($expected)) {
            $diffMinutes = $expected->diffInMinutes($estimated, false);
            $delayHours = (int) round($diffMinutes / 60);

            if ($delayHours <= $graceHours) {
                return [
                    'is_delayed' => false,
                    'delay_hours' => 0,
                    'delay_severity' => 'NONE',
                    'expected' => $expected->toIso8601String(),
                    'estimated' => $estimated->toIso8601String(),
                    'thresholds' => $thresholds,
                ];
            }

            if ($delayHours <= $lowMaxHours) {
                $severity = 'LOW';
            } elseif ($delayHours <= $mediumMaxHours) {
                $severity = 'MEDIUM';
            } else {
                $severity = 'HIGH';
            }

            return [
                'is_delayed' => true,
                'delay_hours' => $delayHours,
                'delay_severity' => $severity,
                'expected' => $expected->toIso8601String(),
                'estimated' => $estimated->toIso8601String(),
                'thresholds' => $thresholds,
            ];
        }

        return [
            'is_delayed' => false,
            'delay_hours' => 0,
            'delay_severity' => 'NONE',
            'expected' => $expected->toIso8601String(),
            'estimated' => $estimated->toIso8601String(),
            'thresholds' => $thresholds,
        ];
    }
}

