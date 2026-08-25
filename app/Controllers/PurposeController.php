<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Services\PurposeService;
use App\Http\Response;
use Exception;
use Throwable;

class PurposeController {
    public function __construct(
        private PurposeService $purposeService
    ) {}

    public function calculate(): void {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            echo json_encode([
                "success" => false,
                "error" => "Invalid method"
            ]);
            exit;
        }
    
        $birthDate = $_POST['birthdate'] ?? '';
        $birthTime = $_POST['birthtime'] ?? '';
        $timezone = $_POST['timezone'] ?? '';

        if ($birthDate === '') {
            Response::json([
                'success' => false,
                'error' => 'Введите дату'
            ], 400);
        }

        if ($birthTime === '') {
            Response::json([
                'success' => false,
                'error' => 'Введите время'
            ], 400);
        }

        if ($timezone === '') {
            Response::json([
                'success' => false,
                'error' => 'Выберите часовой пояс'
            ], 400);
        }

        try {
            $result = $this->purposeService->calculate(
                $birthDate,
                $birthTime,
                $timezone
            );

            Response::json([
                'success' => true,
                'data' => $result
            ]);
        } catch (Throwable $e) {
            Response::json([
                'success' => false,
                'error' => $e->getMessage()
            ], 400);
        }
    }

    public function getForUser(): void {
        if (!isset($_SESSION['user_id'])) {
            Response::json([
                'success' => false,
                'error' => 'Вы не авторизованы'
            ], 401);
        }

        $userId = (int) $_SESSION['user_id'];

        try {
            $result = $this->purposeService->getForUser($userId);

            Response::json($result);
        } catch (Throwable $e) {
            Response::json([
                'success' => false,
                'error' => $e->getMessage()
            ], 400);
        }
    }

    public function save(): void {
        if (!isset($_SESSION['user_id'])) {
            Response::json([
                'success' => false,
                'error' => 'Вы не авторизованы'
            ], 401);
        }

        $data = json_decode(file_get_contents("php://input"), true);

        if (
            !is_array($data) ||
            !isset($data['axis_id'], $data['birth_datetime'])
        ) {
            Response::json([
                'success' => false,
                'error' => 'Некорректные данные'
            ], 400);
        }

        try {
            $this->purposeService->saveToProfile(
                (int) $data['axis_id'], 
                (string) $data['birth_datetime'], 
                (int) $_SESSION['user_id']
                );

            $_SESSION['axis_id'] = (int) $data['axis_id'];
            $_SESSION['birth_datetime'] = (string) $data['birth_datetime'];
            
            Response::json(['success' => true]);
        } catch (Throwable $e) {
            Response::json([
                'success' => false,
                'error' => $e->getMessage()
            ], 400);
        }
    }

    public function status(): void {
        if (!isset($_SESSION['user_id'])) {
            Response::json([
                'success' => false,
                'auth_required' => true
            ], 401);
        }

        $userId = (int) $_SESSION['user_id'];

        $userAxisId =
            $this->purposeService->getSaveStatus($userId);

        $newAxisId =
            $_SESSION['axis_id'] ?? null;

        $newBirthDatetime =
            $_SESSION['birth_datetime'] ?? null;

        Response::json([
            'success' => true,
            'is_logged_in' => true,
            'axis_id' => $newAxisId,
            'birth_datetime' => $newBirthDatetime,
            'need_confirm' =>
                $userAxisId !== null &&
                $userAxisId != $newAxisId
        ]);
    }
}