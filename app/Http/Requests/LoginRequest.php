<?php
declare(strict_types=1);

namespace App\Http\Requests;

use App\Constants\RequestKeys;

final readonly class LoginRequest {
    public function __construct(
        public string $email,
        public string $password
    ) {}

    public static function fromGlobals(): self {
        return new self(
            email: trim($_POST[RequestKeys::EMAIL] ?? ''),
            password: $_POST[RequestKeys::PASSWORD] ?? ''
        );
    }

    public function isValid(): bool {
        return $this->email !== '' && $this->password !== '';
    }
}