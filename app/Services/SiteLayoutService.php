<?php
declare(strict_types=1);

namespace App\Services;

use App\ViewData\SiteLayoutData;

final class SiteLayoutService {
    private const MENUS = [
        'main' => [
            ['url' => '#about', 'title' => 'О предназначении'],
            ['url' => '#calculator', 'title' => 'Рассчитать'],
            ['url' => '#contacts', 'title' => 'Контакты'],
        ],

        'profile' => [
            ['url' => '#profile-info', 'title' => 'Профиль'],
            ['url' => '#purpose', 'title' => 'Ваше предназначение'],
            ['url' => '#contacts', 'title' => 'Контакты'],
        ],

        'services' => [
            ['url' => '#services', 'title' => 'Услуги'],
            ['url' => '#contacts', 'title' => 'Контакты'],
        ],
    ];

    public function build(string $page, bool $isLoggedIn): SiteLayoutData {
        return new SiteLayoutData(
            isLoggedIn: $isLoggedIn,
            menuItems: self::MENUS[$page] ?? []
        );
    }
}