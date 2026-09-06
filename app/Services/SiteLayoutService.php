<?php
declare(strict_types=1);

namespace App\Services;

use App\ViewData\SiteLayoutData;
use App\Constants\Pages;

final class SiteLayoutService {
    private const MENUS = [
        Pages::MAIN => [
            ['url' => '#about', 'title' => 'О предназначении'],
            ['url' => '#calculator', 'title' => 'Рассчитать'],
            ['url' => '#contacts', 'title' => 'Контакты'],
        ],

        Pages::PROFILE => [
            ['url' => '#profile-info', 'title' => 'Профиль'],
            ['url' => '#purpose', 'title' => 'Ваше предназначение'],
            ['url' => '#contacts', 'title' => 'Контакты'],
        ],

        Pages::SERVICES => [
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