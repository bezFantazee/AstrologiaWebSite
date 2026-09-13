<?php
declare(strict_types=1);

namespace App\Contracts;

interface EphemerisInterface {
    public function getTrueNode(
        int $year,
        int $month,
        int $day,
        int $hour,
        int $minute,
        float $timezoneOffset
    ): array;
}