<?php
declare(strict_types=1);

namespace App\Http\Middleware;

use App\Http\Session\AuthSession;
use App\Constants\ResponseKeys;
use App\Http\Response;

final class AuthMiddleware implements MiddlewareInterface {
    public function __construct(
        private AuthSession $authSession
    ) {}

    public function handle(callable $next): void {
        if (!$this->authSession->isAuthenticated()) {
            Response::error(
                'Требуется авторизация',
                401,
                [
                    ResponseKeys::AUTH_REQUIRED => true
                    ]
                );

            return;
        }

        $next();
    }
}