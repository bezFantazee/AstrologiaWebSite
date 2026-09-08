<?php
declare(strict_types=1);

namespace App\DTO;

final class PurposeResult {
    public function __construct(
        public readonly string $southSign,
        public readonly string $northSign,
        public readonly array $purpose
    ) {}
}