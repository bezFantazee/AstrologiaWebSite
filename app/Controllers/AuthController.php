<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Http\Response;
use App\Services\AuthService;
use DateTimeZone;
use DateTime;
use RuntimeException;
use Exception;

class AuthController {
    public function __construct(
        private AuthService $authService
    ) {}

    public function login(): void {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if($email === '' || $password === '') {
            Response::json([
                'success' => false,
                'error' => 'Введите email и пароль'
            ], 400);
            return;
        }

        $user = $this->authService->login(
            $email,
            $password
        );

        if($user === null) {
            Response::json([
                'success' => false,
                'error' => 'Неверный email или пароль'
            ], 401);
            return;
        }

        $savedAxisId = $user['axis_id'] ?? null;

        $newAxisId = $_SESSION['axis_id'] ?? null;

        $savedBirthDatetime = $user['birth_datetime'] ?? null;

        $newBirthDatetime = $_SESSION['birth_datetime'] ?? null;

        $needConfirm =
            $savedAxisId !== null &&
            $newAxisId !== null &&
            (int) $savedAxisId !== (int) $newAxisId;

        if ($newAxisId === null && $savedAxisId !== null) {
            $_SESSION['axis_id'] = (int) $savedAxisId;
        }

        if (
            $newBirthDatetime === null &&
            $savedBirthDatetime !== null
        ) {
            $_SESSION['birth_datetime'] =
                $savedBirthDatetime;
        }

        Response::json([
            'success' => true,
            'axis_id' => $newAxisId,
            'birth_datetime' => $newBirthDatetime,
            'need_confirm' => $needConfirm
        ]);
    }

    public function register(): void {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $birthdate = trim($_POST['birthdate'] ?? '');
        $birthtime = trim($_POST['birthtime'] ?? '');
        $timezone = trim($_POST['timezone'] ?? '');

        if (
            $username === '' ||
            $email === '' ||
            $password === '' ||
            $birthdate === '' ||
            $birthtime === '' ||
            $timezone === ''
        ) {
            Response::json([
                'success' => false,
                'error' => 'Заполните все поля'
            ], 400);
        }

        try {
            //форматируем дату и временную зону
            $fullDatetime = trim($birthdate) . ' ' . trim($birthtime) . ':00';

            $tzObject = new DateTimeZone($timezone);
            $datetimeObject = new DateTime($fullDatetime, $tzObject);
            $offset = $tzObject->getOffset($datetimeObject) / 3600;

            //получаем предназначение
            $axisId = $_SESSION['axis_id'] ?? null;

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

            $_SESSION['user_id'] = $userId;

            error_log('REGISTER SESSION ID: ' . session_id());
            error_log('REGISTER USER ID: ' . $_SESSION['user_id']);

            Response::json([
                'success' => true,
                'user_id' => $userId
            ]);
        } catch (RuntimeException $e) {
            Response::json([
                'success' => false,
                'error' => $e->getMessage()
            ], 400);
        } catch (Exception $e) {

            Response::json([
                'success' => false,
                'error' => 'Ошибка регистрации'
            ], 500);
        }
    }
}