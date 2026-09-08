<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Http\Session\AuthSession;
use App\Views\View;
use App\Services\SiteLayoutService;
use App\Constants\Pages;

class ServicesController {
    public function __construct(
        private View $view,
        private SiteLayoutService $siteLayoutService,
        private AuthSession $authSession
    ) {}

    public function index(): void {
        $layout = $this->siteLayoutService->build(
            page: Pages::SERVICES,
            isLoggedIn: $this->authSession->isAuthenticated()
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