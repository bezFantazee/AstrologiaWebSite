<?php
declare(strict_types=1);

namespace App\DTO;

final class ResgistrationData {
    public function __construct(
        public readonly string $fullDatetime,
        public readonly string $timezone,
        public readonly float $timezoneOffset
    ) {}
}