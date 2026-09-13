<?php
declare(strict_types=1);

namespace App\DTO;

final class Axis {
    public function __construct(
        public readonly ?int $southSignId,
        public readonly ?int $northSignId
    ) {}
}