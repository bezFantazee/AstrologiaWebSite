<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Views\View;
use DateTime;

class AuthPageController
{
    public function __construct(
        private View $view
    ) {}

    public function showLogin(): void
    {
        $email = $_GET['email'] ?? '';

        $this->view->render(
            'login',
            [
                'email' => $email,
                'assets' => [
                    'css' => [],
                    'js' => ['auth.js']
                ]
            ],
            'auth'
        );
    }

    public function showRegister(): void
    {
        $email = $_GET['email'] ?? '';
        $birthDatetime = $_SESSION['birth_datetime'] ?? null;

        $birthDate = '';
        $birthTime = '';

        if ($birthDatetime !== null) {
            $date = new DateTime($birthDatetime);

            $birthDate = $date->format('Y-m-d');
            $birthTime = $date->format('H:i');
        }

        $this->view->render(
            'register',
            [
                'email' => $email,
                'birthDate' => $birthDate,
                'birthTime' => $birthTime,

                'assets' => [
                    'css' => [],
                    'js' => [
                        'register.js',
                        'forms.js'
                    ]
                ]
            ],
            'auth'
        );
    }
}
