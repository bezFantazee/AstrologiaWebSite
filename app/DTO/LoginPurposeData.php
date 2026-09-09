<?php
declare(strict_types=1);

namespace App\DTO;

final class LoginPurposeData
{
    public function __construct(
        public readonly ?int $axisId,
        public readonly ?string $birthDatetime
    ) {}
}