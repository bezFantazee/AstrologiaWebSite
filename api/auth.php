<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/bootstrap.php';

require_once __DIR__ . '/../vendor/autoload.php';

require_once __DIR__ . '/../config/database.php';

use App\Controllers\AuthController;
use App\Repositories\UserRepository;
use App\Services\AuthService;
use App\Http\Response;

$userRepository = new UserRepository($pdo);

$authService = new AuthService(
    $userRepository
);

$authController = new AuthController(
    $authService
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $authController->login();
}

Response::json([
    'success' => false,
    'error' => 'Метод не поддерживается'
], 405);