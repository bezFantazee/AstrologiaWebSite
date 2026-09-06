<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Views\View;
use App\Constants\SessionKeys;
use App\Constants\RequestKeys;
use App\Constants\Pages;
use App\Http\Session\SessionManager;
use DateTime;

class AuthPageController
{
    public function __construct(
        private View $view,
        private SessionManager $session
    ) {}

    public function showLogin(): void
    {
        $email = $_GET[RequestKeys::EMAIL] ?? '';

        $this->view->render(
            Pages::LOGIN,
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
        $email = $_GET[RequestKeys::EMAIL] ?? '';
        $birthDatetime = $this->session->get(SessionKeys::BIRTH_DATETIME) ?? null;

        $birthDate = '';
        $birthTime = '';

        if ($birthDatetime !== null) {
            $date = new DateTime($birthDatetime);

            $birthDate = $date->format('Y-m-d');
            $birthTime = $date->format('H:i');
        }

        $this->view->render(
            Pages::REGISTER,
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
