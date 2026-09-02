<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Repositories\UserRepository;
use App\Views\View;

class ProfileController {
    public function __construct(
        private UserRepository $userRepository,
        private View $view
    ){}

    public function index(): void {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=main');
            exit;
        }

        $user = $this->userRepository->findById(
            (int) $_SESSION['user_id']
        );

        if ($user === null) {
            header('Location: index.php?page=main');
            exit;
        }

        $this->view->render('profile', [
            'user' => $user
        ]);
    }
}