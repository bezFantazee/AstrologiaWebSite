<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Repositories\UserRepository;

class ProfileController {
    public function __construct(
        private UserRepository $userRepository
    ){}

    public function index(): void {
        if(!isset($_SESSION['user_id'])) {
            header("LOcation: login.php");
            exit();
        }

        $user = $this->userRepository->findById(
            (int) $_SESSION['user_id']
        );

        if($user == null) {
            header("LOcation: login.php");
            exit();
        }

        require __DIR__ . '/../../views/pages/profile.php';
    }
}