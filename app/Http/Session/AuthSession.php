<?php
declare(strict_types=1);

namespace App\Http\Session;

use App\Constants\SessionKeys;
use App\Http\Session\SessionManager;

final class AuthSession {
    public function __construct(
        private SessionManager $session
    ) { }

    public function start(int $userId): void {
        $this->session->regenerate();

        $this->session->set(
            SessionKeys::USER_ID,
            $userId
        );
    }

    public function isAuthenticated(): bool {
        return $this->session->has(SessionKeys::USER_ID);
    }

    public function getUserId(): ?int {
        $userId = $this->session->get(SessionKeys::USER_ID);

        return $userId !== null ? (int) $userId : null;
    }

    public function logout(): void {
        $this->session->remove(
            SessionKeys::USER_ID
        );
    }
}