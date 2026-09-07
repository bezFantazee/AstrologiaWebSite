<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Auth\AuthSession;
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
        private SessionManager $session,
        private AuthSession $authSession
    ) {}

    public function login(): void {
        $request = LoginRequest::fromGlobals();

        if (!$request->isValid()) {
            Response::json([
                ResponseKeys::SUCCESS => false,
                ResponseKeys::ERROR => 'Введите email и пароль'
            ], 400);
            return;
        }

        try {
            $user = $this->authService->login(
                $request->email,
                $request->password
            );

            if ($user === null) {
                Response::json([
                    ResponseKeys::SUCCESS => false,
                    ResponseKeys::ERROR => 'Неверный email или пароль'
                ], 401);
                return;
            }

            $purposeData = $this->authService->resolveLoginPurpose($user);

            Response::json([
                ResponseKeys::SUCCESS => true,
                ResponseKeys::AXIS_ID => $purposeData['axis_id'],
                ResponseKeys::BIRTH_DATETIME => $purposeData['birth_datetime'],
                ResponseKeys::NEED_CONFIRM => $purposeData['need_confirm']
            ]);
        } catch (Exception $e) {
            error_log('LOGIN ERROR: ' . $e->getMessage());

            Response::json([
                ResponseKeys::SUCCESS => false,
                ResponseKeys::ERROR => 'Ошибка входа'
            ], 500);
        }
    }

    public function register(): void {
       $request = RegisterRequest::fromGlobals();

        if (!$request->isValid()) {
            Response::json([
                ResponseKeys::SUCCESS => false,
                ResponseKeys::ERROR => 'Заполните все поля'
            ], 400);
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

            $this->session->set(SessionKeys::USER_ID, $userId);

            error_log('REGISTER SESSION ID: ' . session_id());
            error_log('REGISTER USER ID: ' . $this->authSession->getUserId());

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
        try {
                $this->session->destroy();

                Response::json([
                    ResponseKeys::SUCCESS => true
                ]);
            } catch (Exception $e) {
                error_log('LOGOUT ERROR: ' . $e->getMessage());

                Response::json([
                    ResponseKeys::SUCCESS => false,
                    ResponseKeys::ERROR => 'Не удалось завершить сессию'
                ], 500);
            }
    }
}