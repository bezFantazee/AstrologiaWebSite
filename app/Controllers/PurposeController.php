<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Services\PurposeService;
use App\Http\Response;
use App\Constants\SessionKeys;
use App\Constants\RequestKeys;
use App\Constants\ResponseKeys;
use ResourceBundle;
use Throwable;

class PurposeController {
    public function __construct(
        private PurposeService $purposeService
    ) {}

    public function calculate(): void {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            echo json_encode([
                ResponseKeys::SUCCESS => false,
                ResponseKeys::ERROR=> "Invalid method"
            ]);
            exit;
        }
    
        $birthDate = $_POST[RequestKeys::BIRTH_DATE] ?? '';
        $birthTime = $_POST[RequestKeys::BIRTH_TIME] ?? '';
        $timezone = $_POST[RequestKeys::TIMEZONE] ?? '';

        if ($birthDate === '') {
            Response::json([
                ResponseKeys::SUCCESS => false,
                ResponseKeys::ERROR => 'Введите дату'
            ], 400);
        }

        if ($birthTime === '') {
            Response::json([
                ResponseKeys::SUCCESS => false,
                ResponseKeys::ERROR => 'Введите время'
            ], 400);
        }

        if ($timezone === '') {
            Response::json([
                ResponseKeys::SUCCESS => false,
                ResponseKeys::ERROR => 'Выберите часовой пояс'
            ], 400);
        }

        try {
            $result = $this->purposeService->calculate(
                $birthDate,
                $birthTime,
                $timezone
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
        if (!isset($_SESSION[SessionKeys::USER_ID])) {
            Response::json([
                ResponseKeys::SUCCESS => false,
                ResponseKeys::ERROR => 'Вы не авторизованы'
            ], 401);
        }

        $userId = (int) $_SESSION[SessionKeys::USER_ID];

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
        if (!isset($_SESSION[SessionKeys::USER_ID])) {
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
                (int) $_SESSION[SessionKeys::USER_ID]
                );

            $_SESSION[SessionKeys::AXIS_ID] = (int) $data[RequestKeys::AXIS_ID];
            $_SESSION[SessionKeys::BIRTH_DATETIME] = (string) $data[RequestKeys::BIRTH_DATETIME];
            
            Response::json([ResponseKeys::SUCCESS => true]);
        } catch (Throwable $e) {
            Response::json([
                ResponseKeys::SUCCESS => false,
                ResponseKeys::ERROR => $e->getMessage()
            ], 400);
        }
    }

    public function status(): void {
        if (!isset($_SESSION[SessionKeys::USER_ID])) {
            Response::json([
                ResponseKeys::SUCCESS => false,
                ResponseKeys::AUTH_REQUIRED => true
            ], 401);
        }

        $userId = (int) $_SESSION[SessionKeys::USER_ID];

        $userAxisId =
            $this->purposeService->getSaveStatus($userId);

        $newAxisId =
            $_SESSION[SessionKeys::AXIS_ID] ?? null;

        $newBirthDatetime =
            $_SESSION[SessionKeys::BIRTH_DATETIME] ?? null;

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