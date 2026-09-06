<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Http\Response;
use App\Services\AuthService;
use App\Constants\SessionKeys;
use App\Constants\RequestKeys;
use App\Constants\ResponseKeys;
use DateTimeZone;
use DateTime;
use RuntimeException;
use Exception;

class AuthController {
    public function __construct(
        private AuthService $authService
    ) {}

    public function login(): void {
        $email = trim($_POST[RequestKeys::EMAIL] ?? '');
        $password = $_POST[RequestKeys::PASSWORD] ?? '';

        if($email === '' || $password === '') {
            Response::json([
                ResponseKeys::SUCCESS => false,
                ResponseKeys::ERROR => 'Введите email и пароль'
            ], 400);
            return;
        }

        $user = $this->authService->login(
            $email,
            $password
        );

        if($user === null) {
            Response::json([
                ResponseKeys::SUCCESS => false,
                ResponseKeys::ERROR => 'Неверный email или пароль'
            ], 401);
            return;
        }

        $savedAxisId = $user['axis_id'] ?? null;

        $newAxisId = $_SESSION[SessionKeys::AXIS_ID] ?? null;

        $savedBirthDatetime = $user['birth_datetime'] ?? null;

        $newBirthDatetime = $_SESSION[SessionKeys::BIRTH_DATETIME] ?? null;

        $needConfirm =
            $savedAxisId !== null &&
            $newAxisId !== null &&
            (int) $savedAxisId !== (int) $newAxisId;

        if ($newAxisId === null && $savedAxisId !== null) {
            $_SESSION[SessionKeys::AXIS_ID] = (int) $savedAxisId;
        }

        if (
            $newBirthDatetime === null &&
            $savedBirthDatetime !== null
        ) {
            $_SESSION[SessionKeys::BIRTH_DATETIME] =
                $savedBirthDatetime;
        }

        Response::json([
            ResponseKeys::SUCCESS => true,
            ResponseKeys::AXIS_ID => $newAxisId,
            ResponseKeys::BIRTH_DATETIME => $newBirthDatetime,
            ResponseKeys::NEED_CONFIRM => $needConfirm
        ]);
    }

    public function register(): void {
        $username = trim($_POST[RequestKeys::USERNAME] ?? '');
        $email = trim($_POST[RequestKeys::EMAIL] ?? '');
        $password = $_POST[RequestKeys::PASSWORD] ?? '';
        $birthdate = trim($_POST[RequestKeys::BIRTH_DATE] ?? '');
        $birthtime = trim($_POST[RequestKeys::BIRTH_TIME] ?? '');
        $timezone = trim($_POST[RequestKeys::TIMEZONE] ?? '');

        if (
            $username === '' ||
            $email === '' ||
            $password === '' ||
            $birthdate === '' ||
            $birthtime === '' ||
            $timezone === ''
        ) {
            Response::json([
                ResponseKeys::SUCCESS => false,
                ResponseKeys::ERROR => 'Заполните все поля'
            ], 400);
        }

        try {
            //форматируем дату и временную зону
            $fullDatetime = trim($birthdate) . ' ' . trim($birthtime) . ':00';

            $tzObject = new DateTimeZone($timezone);
            $datetimeObject = new DateTime($fullDatetime, $tzObject);
            $offset = $tzObject->getOffset($datetimeObject) / 3600;

            //получаем предназначение
            $axisId = $_SESSION[SessionKeys::AXIS_ID] ?? null;

            //вставка пользователя
            $userId = $this->authService->register(
                $username,
                $email,
                $password,
                $fullDatetime,
                $timezone,
                $offset,
                $axisId
            );

            $_SESSION[SessionKeys::USER_ID] = $userId;

            error_log('REGISTER SESSION ID: ' . session_id());
            error_log('REGISTER USER ID: ' . $_SESSION[SessionKeys::USER_ID]);

            Response::json([
                ResponseKeys::SUCCESS => true,
                ResponseKeys::USER_ID => $userId
            ]);
        } catch (RuntimeException $e) {
            Response::json([
                ResponseKeys::SUCCESS => false,
                ResponseKeys::ERROR => $e->getMessage()
            ], 400);
        } catch (Exception $e) {

            Response::json([
                ResponseKeys::SUCCESS => false,
                ResponseKeys::ERROR => 'Ошибка регистрации'
            ], 500);
        }
    }

    public function logout(): void {
        $_SESSION = [];

        // удаление coockies
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        
        session_destroy();
        
        Response::json([
            ResponseKeys::SUCCESS => true
        ]);
    }
}