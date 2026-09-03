<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Views\View;

class AuthPageController {
    public function __construct(
        private View $view
    ) {}

    public function showLogin(): void {
        $email = $_GET['email'] ?? '';

        $this->view->render(
            'login',
            ['email' => $email],
            'auth' 
        );
    }

    public function showRegister(): void {
        $email = $_GET['email'] ?? '';
        $birthDatetime = $_SESSION['birth_datetime'] ?? null;

        $this->view->render(
            'register',
            [
                'email' => $email,
                'birthDatetime' => $birthDatetime
            ],
            'auth'
        );
    }
}