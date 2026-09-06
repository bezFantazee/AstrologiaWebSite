<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Repositories\UserRepository;
use App\Views\View;
use App\Services\SiteLayoutService;
use App\Constants\SessionKeys;
use App\Constants\Pages;

class ProfileController {
    public function __construct(
        private UserRepository $userRepository,
        private View $view,
        private SiteLayoutService $siteLayoutService
    ){}

    public function index(): void {
        if (!isset($_SESSION[SessionKeys::USER_ID])) {
            header('Location: index.php?page=main');
            exit;
        }

        $user = $this->userRepository->findById(
            (int) $_SESSION[SessionKeys::USER_ID]
        );

        if ($user === null) {
            header('Location: index.php?page=main');
            exit;
        }

        $layout = $this->siteLayoutService->build(
            page: Pages::PROFILE,
            isLoggedIn: isset($_SESSION[SessionKeys::USER_ID])
        );

        $this->view->render(
            Pages::PROFILE, 
            [ 
                'user' => $user,
                'site' => $layout,

                'assets' => [
                    'css' => [],
                    'js' => ['profile.js', 'main.js']
                ]
                ]
            );
    }
}