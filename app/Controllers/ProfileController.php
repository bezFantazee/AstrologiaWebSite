<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Auth\AuthSession;
use App\Repositories\UserRepository;
use App\Views\View;
use App\Services\SiteLayoutService;
use App\Constants\SessionKeys;
use App\Constants\Pages;
use App\Http\Session\SessionManager;

class ProfileController {
    public function __construct(
        private UserRepository $userRepository,
        private View $view,
        private SiteLayoutService $siteLayoutService,
        private SessionManager $session,
        private AuthSession $authSession
    ){}

    public function index(): void {
        if (!$this->authSession->isAuthenticated()) {
            header('Location: index.php?page=main');
            exit;
        }

        $user = $this->userRepository->findById(
            $this->authSession->getUserId()
        );

        if ($user === null) {
            header('Location: index.php?page=main');
            exit;
        }

        $layout = $this->siteLayoutService->build(
            page: Pages::PROFILE,
            isLoggedIn: $this->authSession->isAuthenticated()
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