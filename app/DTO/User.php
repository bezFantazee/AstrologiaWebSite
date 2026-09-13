<?php
declare(strict_types=1);

namespace App\DTO;

final class User {
    public function __construct(
        public readonly int $id,
        public readonly string $userName,
        public readonly string $email,
        public readonly string $password,
        public readonly ?string $birthDatetime,
        public readonly ?int $axisId,
        public readonly ?string $timezoneName = null,
        public readonly ?float $timezoneOffset = null,
    ) {}
}