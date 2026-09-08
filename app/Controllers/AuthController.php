<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Http\Response;
use App\Services\AuthService;
use App\Constants\SessionKeys;
use App\Constants\ResponseKeys;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Session\SessionManager;
use RuntimeException;
use Exception;

class AuthController {
    public function __construct(
        private AuthService $authService,
        private SessionManager $session
    ) {}

    public function login(): void {
        $request = LoginRequest::fromGlobals();

        if (!$request->isValid()) {
            Response::error('Введите email и пароль', 400);
            return;
        }

        try {
            $user = $this->authService->login(
                $request->email,
                $request->password
            );

            if ($user === null) {
                Response::error('Неверный email или пароль', 401);
                return;
            }

            $purposeData = $this->authService->resolveLoginPurpose($user);

            Response::success([
                'axis_id' => $purposeData['axis_id'],
                'birth_datetime' => $purposeData['birth_datetime'],
                'need_confirm' => $purposeData['need_confirm']
            ]);
        } catch (Exception $e) {
            error_log('LOGIN ERROR: ' . $e->getMessage());

            Response::error('Ошибка входа', 500);
        }
    }

    public function register(): void {
       $request = RegisterRequest::fromGlobals();

        if (!$request->isValid()) {
            Response::error('Заполните все поля', 400);
            return;
        }

        try {
            $axisId = $this->session->get(SessionKeys::AXIS_ID) ?? null;

            $userId = $this->authService->register(
                $request->username,
                $request->email,
                $request->password,
                $request->birthDate,
                $request->birthTime,
                $request->timezone,
                $axisId
            );

            Response::success([ 'user_id' => $userId ]);
        } catch (RuntimeException $e) {
            Response::error($e->getMessage(), 400);
        } catch (Exception $e) {
            Response::error('Ошибка регистрации', 500);
        }
    }

    public function logout(): void {
        try {
                $this->session->destroy();

                Response::success();
            } catch (Exception $e) {
                error_log('LOGOUT ERROR: ' . $e->getMessage());

                Response::error('Не удалось завершить сессию', 500);
            }
    }
}