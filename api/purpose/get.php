<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/bootstrap.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use App\Controllers\PurposeController;
use App\Http\Response;
use App\Infrastructure\SwissEphemeris;
use App\Repositories\AxisRepository;
use App\Repositories\PurposeRepository;
use App\Repositories\SignRepository;
use App\Repositories\UserRepository;
use App\Services\PurposeService;

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    Response::json([
        'success' => false,
        'error' => 'Метод запроса не поддерживается'
    ], 405);
}

$userRepository = new UserRepository($pdo);
$signRepository = new SignRepository($pdo);
$axisRepository = new AxisRepository($pdo);
$purposeRepository = new PurposeRepository($pdo);
$ephemeris = new SwissEphemeris();

$purposeService = new PurposeService(
    $ephemeris,
    $signRepository,
    $axisRepository,
    $purposeRepository,
    $userRepository
);

$controller = new PurposeController(
    $purposeService
);

$controller->getForUser();