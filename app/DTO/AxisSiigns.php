<?php
declare(strict_types=1);

namespace App\DTO;

final class AxisSigns {
    public function __construct(
        public readonly string $southSign,
        public readonly string $northSign
    ) {}
}
