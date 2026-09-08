<?php
declare(strict_types=1);

namespace App\DTO;

final class RegisterResult {
    public function __construct(
        public readonly int $userId
    ) {}
}