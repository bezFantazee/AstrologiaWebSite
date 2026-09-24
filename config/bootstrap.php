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

// ====================
// Infrastructure
// ====================

$container->set(PDO::class, function () {
    return require __DIR__ . '/database.php';
});

$container->set(
    SessionManager::class,
    fn () => new SessionManager()
);

$container->set(
    EphemerisInterface::class,
    fn () => new SwissEphemeris()
);

$container->set(
    View::class,
    function () {
        return new View();
    }
);


// ====================
// Sessions
// ====================

$container->set(
    AuthSession::class,
    function ($container) {
        return new AuthSession(
            $container->get(SessionManager::class)
        );
    }
);

$container->set(
    PurposeSession::class,
    function ($container) {
        return new PurposeSession(
            $container->get(SessionManager::class)
        );
    }
);

//Middleware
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


// ====================
// Repositories
// ====================

$container->set(
    UserRepository::class,
    fn ($container) => new UserRepository(
        $container->get(PDO::class)
    )
);

$container->set(
    PurposeRepository::class,
    fn ($container) => new PurposeRepository(
        $container->get(PDO::class)
    )
);

$container->set(
    AxisRepository::class,
    fn ($container) => new AxisRepository(
        $container->get(PDO::class)
    )
);

$container->set(
    SignRepository::class,
    fn ($container) => new SignRepository(
        $container->get(PDO::class)
    )
);


// ====================
// Services
// ====================

$container->set(
    AxisService::class,
    fn ($container) => new AxisService(
        $container->get(AxisRepository::class),
        $container->get(SignRepository::class)
    )
);

$container->set(
    PurposeBuilder::class,
    fn () => new PurposeBuilder()
);

$container->set(
    SiteLayoutService::class,
    fn () => new SiteLayoutService()
);

$container->set(
    AuthService::class,
    fn ($container) => new AuthService(
        $container->get(UserRepository::class),
        $container->get(AuthSession::class),
        $container->get(PurposeSession::class)
    )
);

$container->set(
    PurposeService::class,
    fn ($container) => new PurposeService(
        $container->get(EphemerisInterface::class),
        $container->get(PurposeRepository::class),
        $container->get(UserRepository::class),
        $container->get(PurposeSession::class),
        $container->get(PurposeBuilder::class),
        $container->get(AxisService::class)
    )
);


// ====================
// Controllers
// ====================

$container->set(
    AuthController::class,
    fn ($container) => new AuthController(
        $container->get(AuthService::class),
        $container->get(SessionManager::class)
    )
);

$container->set(
    PurposeController::class,
    fn ($container) => new PurposeController(
        $container->get(PurposeService::class),
        $container->get(SessionManager::class),
        $container->get(AuthSession::class)
    )
);

$container->set(
    ProfileController::class,
    fn ($container) => new ProfileController(
        $container->get(UserRepository::class),
        $container->get(View::class),
        $container->get(SiteLayoutService::class),
        $container->get(AuthSession::class)
    )
);

$container->set(
    MainController::class,
    fn ($container) => new MainController(
        $container->get(View::class),
        $container->get(SiteLayoutService::class),
        $container->get(AuthSession::class)
    )
);

$container->set(
    ServicesController::class,
    fn ($container) => new ServicesController(
        $container->get(View::class),
        $container->get(SiteLayoutService::class),
        $container->get(AuthSession::class)
    )
);

$container->set(
    AuthPageController::class,
    fn ($container) => new AuthPageController(
        $container->get(View::class),
        $container->get(SessionManager::class)
    )
);