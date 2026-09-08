<?php
declare(strict_types=1);

namespace App\DTO;

final class LoginResult {
    public function __construct(
        public readonly int $userId,
        public readonly ?int $axisId,
        public readonly ?string $birthDatetime,
        public readonly bool $needConfirm
    ) {}
}