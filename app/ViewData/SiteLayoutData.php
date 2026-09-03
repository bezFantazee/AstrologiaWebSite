<?php
declare(strict_types=1);

namespace App\ViewData;

final class SiteLayoutData {
    public function __construct(
        public readonly bool $isLoggedIn,
        public readonly array $menuItems
    ) {}
}