<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/bootstrap.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use App\Routing\Router;

$router = new Router($container);

require_once __DIR__ . '/../../config/routes.php';

$router->dispatch();

// use App\Controllers\PurposeController;
// use App\Http\Response;
// use App\Infrastructure\SwissEphemeris;
// use App\Repositories\AxisRepository;
// use App\Repositories\PurposeRepository;
// use App\Repositories\SignRepository;
// use App\Repositories\UserRepository;
// use App\Services\PurposeService;

// if ($_SERVER["REQUEST_METHOD"] !== "POST") {
//     Response::json([
//         "success" => false,
//         "error" => "Метод запроса не поддерживается"
//     ], 405);
// }

// $signRepository = new SignRepository($pdo);
// $axisRepository = new AxisRepository($pdo);
// $purposeRepository = new PurposeRepository($pdo);
// $userRepository = new UserRepository($pdo);

// $ephemeris = new SwissEphemeris();

// $purposeService = new PurposeService(
//     $ephemeris,
//     $signRepository,
//     $axisRepository,
//     $purposeRepository,
//     $userRepository
// );

// $purposeController = new PurposeController(
//     $purposeService
// );

// $purposeController->calculate();