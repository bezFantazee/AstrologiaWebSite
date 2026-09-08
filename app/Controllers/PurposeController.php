<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Http\Session\AuthSession;
use App\Services\PurposeService;
use App\Http\Response;
use App\Constants\SessionKeys;
use App\Constants\RequestKeys;
use App\Constants\ResponseKeys;
use App\Http\Requests\CalculatePurposeRequest;
use App\Http\Session\SessionManager;
use Throwable;

class PurposeController {
    public function __construct(
        private PurposeService $purposeService,
        private SessionManager $session,
        private AuthSession $authSession
    ) {}

    public function calculate(): void {
        $request = CalculatePurposeRequest::fromGlobals();

        if (!$request->isValid()) {
            Response::error('Заполните все поля', 400);
        }

        try {
            $result = $this->purposeService->calculate(
                $request->birthDate,
                $request->birthTime,
                $request->timezone
            );

            Response::success([
                'southSign' => $result->southSign,
                'northSign' => $result->northSign,
                'purpose' => $result->purpose
            ]);
        } catch (Throwable $e) {
            Response::error($e->getMessage(), 400);
        }
    }

    public function getForUser(): void {
        $userId = $this->authSession->getUserId();

        try {
            $result = $this->purposeService->getForUser($userId);

            Response::success([
                'southSign' => $result->southSign,
                'northSign' => $result->northSign,
                'purpose' => $result->purpose
            ]);
        } catch (Throwable $e) {
            Response::error($e->getMessage(), 400);
        }
    }

    public function save(): void {
        $data = json_decode(file_get_contents("php://input"), true);

        if (
            !is_array($data) ||
            !isset($data[RequestKeys::AXIS_ID], $data[RequestKeys::BIRTH_DATETIME])
        ) {
            Response::error('Некорректные данные', 400);
        }

        try {
            $this->purposeService->saveToProfile(
                (int) $data[RequestKeys::AXIS_ID], 
                (string) $data[RequestKeys::BIRTH_DATETIME], 
                $this->authSession->getUserId()
                );

            $this->session->set(SessionKeys::AXIS_ID, (int) $data[RequestKeys::AXIS_ID]);
            $this->session->set(SessionKeys::BIRTH_DATETIME, (string) $data[RequestKeys::BIRTH_DATETIME]);
            
            Response::success();
        } catch (Throwable $e) {
            Response::error($e->getMessage(), 400);
        }
    }

    public function status(): void {
        $userId = $this->authSession->getUserId();

        $userAxisId =
            $this->purposeService->getSaveStatus($userId);

        $newAxisId =
            $this->session->get(SessionKeys::AXIS_ID) ?? null;

        $newBirthDatetime =
            $this->session->get(SessionKeys::BIRTH_DATETIME) ?? null;

        Response::success([
            'is_logged_in' => true,
            'axis_id' => $newAxisId,
            'birth_datetime' => $newBirthDatetime,
            'need_confirm' =>
                $userAxisId !== null &&
                $userAxisId != $newAxisId
        ]);
    }
}