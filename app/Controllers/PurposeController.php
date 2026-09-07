<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Auth\AuthSession;
use App\Services\PurposeService;
use App\Http\Response;
use App\Constants\SessionKeys;
use App\Constants\RequestKeys;
use App\Constants\ResponseKeys;
use App\Http\Requests\CalculatePurposeRequest;
use App\Http\Session\SessionManager;
use ResourceBundle;
use Throwable;

class PurposeController {
    public function __construct(
        private PurposeService $purposeService,
        private SessionManager $session,
        private AuthSession $authSession
    ) {}

    public function calculate(): void {
        $request = CalculatePurposeRequest::fromGlobals();

        if ($request->isValid()) {
            Response::json([
                ResponseKeys::SUCCESS => false,
                ResponseKeys::ERROR => 'Заполните все поля'
            ], 400);
        }

        try {
            $result = $this->purposeService->calculate(
                $request->birthDate,
                $request->birthTime,
                $request->timezone
            );

            Response::json([
                ResponseKeys::SUCCESS => true,
                ResponseKeys::DATA => $result
            ]);
        } catch (Throwable $e) {
            Response::json([
                ResponseKeys::SUCCESS => false,
                ResponseKeys::ERROR => $e->getMessage()
            ], 400);
        }
    }

    public function getForUser(): void {
        if (!$this->authSession->isAuthenticated()) {
            Response::json([
                ResponseKeys::SUCCESS => false,
                ResponseKeys::ERROR => 'Вы не авторизованы'
            ], 401);
        }

        $userId = $this->authSession->getUserId();

        try {
            $result = $this->purposeService->getForUser($userId);

            Response::json($result);
        } catch (Throwable $e) {
            Response::json([
                ResponseKeys::SUCCESS => false,
                ResponseKeys::ERROR => $e->getMessage()
            ], 400);
        }
    }

    public function save(): void {
        if (!$this->authSession->isAuthenticated()) {
            Response::json([
                ResponseKeys::SUCCESS => false,
                ResponseKeys::ERROR => 'Вы не авторизованы'
            ], 401);
        }

        $data = json_decode(file_get_contents("php://input"), true);

        if (
            !is_array($data) ||
            !isset($data[RequestKeys::AXIS_ID], $data[RequestKeys::BIRTH_DATETIME])
        ) {
            Response::json([
                ResponseKeys::SUCCESS => false,
                ResponseKeys::ERROR => 'Некорректные данные'
            ], 400);
        }

        try {
            $this->purposeService->saveToProfile(
                (int) $data[RequestKeys::AXIS_ID], 
                (string) $data[RequestKeys::BIRTH_DATETIME], 
                $this->authSession->getUserId()
                );

            $this->session->set(SessionKeys::AXIS_ID, (int) $data[RequestKeys::AXIS_ID]);
            $this->session->set(SessionKeys::BIRTH_DATETIME, (string) $data[RequestKeys::BIRTH_DATETIME]);
            
            Response::json([ResponseKeys::SUCCESS => true]);
        } catch (Throwable $e) {
            Response::json([
                ResponseKeys::SUCCESS => false,
                ResponseKeys::ERROR => $e->getMessage()
            ], 400);
        }
    }

    public function status(): void {
        if (!$this->authSession->isAuthenticated()) {
            Response::json([
                ResponseKeys::SUCCESS => false,
                ResponseKeys::AUTH_REQUIRED => true
            ], 401);
        }

        $userId = $this->authSession->getUserId();

        $userAxisId =
            $this->purposeService->getSaveStatus($userId);

        $newAxisId =
            $this->session->get(SessionKeys::AXIS_ID) ?? null;

        $newBirthDatetime =
            $this->session->get(SessionKeys::BIRTH_DATETIME) ?? null;

        Response::json([
            ResponseKeys::SUCCESS => true,
            ResponseKeys::IS_LOGGED_IN => true,
            ResponseKeys::AXIS_ID => $newAxisId,
            ResponseKeys::BIRTH_DATETIME => $newBirthDatetime,
            ResponseKeys::NEED_CONFIRM =>
                $userAxisId !== null &&
                $userAxisId != $newAxisId
        ]);
    }
}