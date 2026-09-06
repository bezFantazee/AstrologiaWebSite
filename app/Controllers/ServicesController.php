<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Views\View;
use App\Services\SiteLayoutService;
use App\Constants\SessionKeys;
use App\Constants\Pages;

class ServicesController {
    public function __construct(
        private View $view,
        private SiteLayoutService $siteLayoutService
    ) {}

    public function index(): void {
        $layout = $this->siteLayoutService->build(
            page: Pages::SERVICES,
            isLoggedIn: isset($_SESSION[SessionKeys::USER_ID])
        );

        $this->view->render(
            Pages::SERVICES,
            [
                'site' => $layout,
                'assets' => [
                    'css' => [],
                    'js' => ['main.js']
                ]
            ]
            );
    }
}