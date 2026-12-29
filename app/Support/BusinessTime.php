<?php

namespace App\Support;

use Carbon\CarbonImmutable;

class BusinessTime
{
    public static function now(): CarbonImmutable
    {
        return CarbonImmutable::now(config('app.display_timezone'));
    }

    public static function utcRange(string $from, string $to): array
    {
        $timezone = config('app.display_timezone');

        return [
            CarbonImmutable::parse($from, $timezone)->startOfDay()->utc(),
            CarbonImmutable::parse($to, $timezone)->startOfDay()->addDay()->utc(),
        ];
    }
}
