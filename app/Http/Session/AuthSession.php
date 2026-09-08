<?php
declare(strict_types=1);

namespace App\Http\Session;

use App\Constants\SessionKeys;
use App\Http\Session\SessionManager;

final class AuthSession {
    public function __construct(
        private SessionManager $session
    ) { }

    public function isAuthenticated(): bool {
        return $this->session->has(SessionKeys::USER_ID);
    }

    public function getUserId(): ?int {
        $userId = $this->session->get(SessionKeys::USER_ID);

        return $userId !== null ? (int) $userId : null;
    }
}