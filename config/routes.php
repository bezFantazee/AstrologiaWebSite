<?php

use App\Controllers\PurposeController;
use App\Routing\Router;

return function (Router $router): void {
    $router->get(
        '/api/purpose/status',
        [PurposeController::class, 'status']
    );

    $router->get(
        '/api/purpose/get',
        [PurposeController::class, 'get']
    );

    $router->post(
        '/api/purpose/calculate',
        [PurposeController::class, 'calculate']
    );

    $router->post(
        '/api/purpose/save',
        [PurposeController::class, 'save']
    );
};