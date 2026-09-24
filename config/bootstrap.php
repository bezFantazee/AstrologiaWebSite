<?php

declare(strict_types=1);

error_reporting(E_ALL);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Http\Session\AuthSession;
use App\Controllers\PurposeController;
use App\Container\Container;
use App\Contracts\EphemerisInterface;
use App\Controllers\AuthController;
use App\Repositories\UserRepository;
use App\Repositories\PurposeRepository;
use App\Infrastructure\SwissEphemeris;
use App\Services\AuthService;
use App\Services\PurposeService;
use App\Controllers\MainController;
use App\Controllers\ProfileController;
use App\Controllers\ServicesController;
use App\Views\View;
use App\Controllers\AuthPageController;
use App\Http\Middleware\AuthMiddleware;
use App\Http\Middleware\AuthPageMiddleware;
use App\Http\Session\PurposeSession;
use App\Http\Session\SessionManager;
use App\Repositories\AxisRepository;
use App\Repositories\SignRepository;
use App\Services\AxisService;
use App\Services\SiteLayoutService;
use App\Services\PurposeBuilder;

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_start();
}

require_once __DIR__ . '/database.php';

$container = new Container();

$container->set(
    EphemerisInterface::class,
    function () {
        return new SwissEphemeris();
    }
);

$container->set(
    AuthMiddleware::class,
    function ($container) {
        return new AuthMiddleware(
            $container->get(AuthSession::class)
        );
    }
);

$container->set(
    AuthPageMiddleware::class,
    function ($container) {
        return new AuthPageMiddleware(
            $container->get(AuthSession::class)
        );
    }
);

$container->set(
    AuthPageController::class,
    function ($container) {
        return new AuthPageController(
            $container->get(View::class),
            $container->get(SessionManager::class)
        );
    }
);

$container->set(
    View::class,
    function () {
        return new View();
    }
);

$container->set(
    SessionManager::class,
    function() {
        return new SessionManager();
    }
);

$container->set(
    AuthSession::class,
    function() {
        $session = new SessionManager();
        return new AuthSession($session);
    }
);

$container->set(
    PurposeSession::class,
    function() {
        $session = new SessionManager();
        return new PurposeSession($session);
    }
);

$container->set(
    MainController::class,
    function ($container) {
        $siteLayoutService = new SiteLayoutService();

        return new MainController(
            $container->get(View::class),
            $siteLayoutService,
            $container->get(AuthSession::class)
        );
    }
);

$container->set(
    ServicesController::class,
    function($container) {
        $siteLayoutService = new SiteLayoutService();

        return new ServicesController(
            $container->get(View::class),
            $siteLayoutService,
            $container->get(AuthSession::class)
        );
    }
);

$container->set(
    ProfileController::class,
    function ($container) use ($pdo) {
        $userRepository = new UserRepository($pdo);
        $siteLayoutService = new SiteLayoutService();

        return new ProfileController(
            $userRepository,
            $container->get(View::class),
            $siteLayoutService,
            $container->get(AuthSession::class)
            );
    }
);

$container->set(
    PurposeController::class,
    function ($container) use ($pdo) {
        $userRepository = new UserRepository($pdo);
        $purposeRepository = new PurposeRepository($pdo);

        $axisRepository = new AxisRepository($pdo);
        $signRepository = new SignRepository($pdo);

        $axisService = new AxisService($axisRepository, $signRepository);

        $purposeService = new PurposeService(
            $container->get(EphemerisInterface::class),
            $purposeRepository,
            $userRepository,
            $container->get(PurposeSession::class),
            new PurposeBuilder(),
            $axisService
        );

        return new PurposeController(
            $purposeService,
            $container->get(SessionManager::class),
            $container->get(AuthSession::class)
        );
    }
);

$container->set(
    AuthController::class,
    function ($container) use ($pdo) {
        $userRepository = new UserRepository($pdo);

        $authService = new AuthService(
            $userRepository,
            $container->get(AuthSession::class),
            $container->get(PurposeSession::class)
        );

        return new AuthController(
            $authService,
            $container->get(SessionManager::class)
        );
    }
);