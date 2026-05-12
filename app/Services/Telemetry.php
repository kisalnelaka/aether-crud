<?php

declare(strict_types=1);

namespace App\Services;

final class Telemetry
{
    private static int $queryCount = 0;
    private static float $queryTime = 0;
    private static array $logs = [];

    public static function logQuery(string $sql, float $durationMs): void
    {
        self::$queryCount++;
        self::$queryTime += $durationMs;
        self::$logs[] = [
            'sql' => $sql,
            'duration' => $durationMs,
            'time' => microtime(true)
        ];
    }

    public static function getStats(): array
    {
        $mem = memory_get_usage(true);
        $peak = memory_get_peak_usage(true);
        
        $duration = 0;
        if (defined('AETHER_START')) {
            $duration = (hrtime(true) - AETHER_START) / 1_000_000;
        }

        return [
            'request_time_ms' => round($duration, 3),
            'memory_mb' => round($mem / 1024 / 1024, 2),
            'memory_peak_mb' => round($peak / 1024 / 1024, 2),
            'query_count' => self::$queryCount,
            'query_time_ms' => round(self::$queryTime, 3),
            'php_version' => PHP_VERSION,
            'os' => PHP_OS,
        ];
    }

    public static function getLogs(): array
    {
        return self::$logs;
    }
}
