<?php
declare(strict_types=1);

namespace App\DTO;

final class Purpose {
    public function __construct(
        public readonly int $nodeId,
        public readonly string $title,
        public readonly string $description,
        public readonly string $conclusion,
        public readonly ?string $content
    ) {}
}