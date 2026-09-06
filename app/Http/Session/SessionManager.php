<?php
declare(strict_types=1);

namespace App\Http\Session;

use RuntimeException;

final class SessionManager {
    public function get(string $key): mixed {
        return $_SESSION[$key] ?? null;
    }

    public function set(string $key, mixed $value): void {
        $_SESSION[$key] = $value;
    }

    public function has(string $key): bool {
        return isset($_SESSION[$key]);
    }

    public function remove(string $key): void {
        unset($_SESSION[$key]);
    }

    public function clear(): void {
        $_SESSION = [];
    }

    public function regenerate(): void {
        session_regenerate_id(true);
    }

    public function destroy(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        if (!session_destroy()) {
            throw new RuntimeException('Не удалось уничтожить сессию');
        }
    }
}