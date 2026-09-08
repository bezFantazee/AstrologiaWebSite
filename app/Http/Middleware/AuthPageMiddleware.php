<?php
declare(strict_types=1);

namespace App\Http\Middleware;

use App\Http\Session\AuthSession;

final class AuthPageMiddleware implements MiddlewareInterface {
    public function __construct(
        private AuthSession $authSession
    ){}

    public function handle(callable $next): void {
        if(!$this->authSession->isAuthenticated()) {
            header('Location: /astrologiaWebSite/index.php?page=main');
            exit;
        }

        $next();
    }
}