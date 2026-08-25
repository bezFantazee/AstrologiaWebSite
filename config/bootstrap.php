<?php

declare(strict_types=1);

error_reporting(E_ALL);

use App\Controllers\PurposeController;
use App\Routing\Container;
use App\Repositories\UserRepository;
use App\Repositories\SignRepository;
use App\Repositories\AxisRepository;
use App\Repositories\PurposeRepository;
use App\Infrastructure\SwissEphemeris;
use App\Services\PurposeService;

if (session_status()==PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/database.php';

$container = new Container();

$container->set(
    PurposeController::class,
    function ($container) use ($pdo) {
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

        return new PurposeController(
            $purposeService
        );
    }
);