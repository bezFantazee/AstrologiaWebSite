<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Auth\AuthSession;
use App\Views\View;
use App\Services\SiteLayoutService;
use App\Constants\SessionKeys;
use App\Constants\Pages;
use App\Http\Session\SessionManager;

class MainController {
    public function __construct(
        private View $view,
        private SiteLayoutService $siteLayoutService,
        private SessionManager $session,
        private AuthSession $authSession
    ) {}

    public function index(): void {
        $layout = $this->siteLayoutService->build(
            page: Pages::MAIN,
            isLoggedIn: $this->authSession->isAuthenticated()
        );

        $this->view->render(
            Pages::MAIN,
            [ 
                'site' => $layout,
                'assets' => [
                    'css' => [],
                    'js' => [
                        'main.js',
                        'forms.js',
                        'auth.js'
                    ]
                ]
            ],
            );
    }
}