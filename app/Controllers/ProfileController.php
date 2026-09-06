<?php
declare(strict_types=1);
namespace App\Controllers;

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
        private SessionManager $session
    ){}

    public function index(): void {
        if (!$this->session->has(SessionKeys::USER_ID)) {
            header('Location: index.php?page=main');
            exit;
        }

        $user = $this->userRepository->findById(
            (int) $this->session->get(SessionKeys::USER_ID)
        );

        if ($user === null) {
            header('Location: index.php?page=main');
            exit;
        }

        $layout = $this->siteLayoutService->build(
            page: Pages::PROFILE,
            isLoggedIn: $this->session->has(SessionKeys::USER_ID)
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