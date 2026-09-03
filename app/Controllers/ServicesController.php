<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Views\View;
use App\Services\SiteLayoutService;

class ServicesController {
    public function __construct(
        private View $view,
        private SiteLayoutService $siteLayoutService
    ) {}

    public function index(): void {
        $layout = $this->siteLayoutService->build(
            page: 'services',
            isLoggedIn: isset($_SESSION['user_id'])
        );

        $this->view->render(
            'services',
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