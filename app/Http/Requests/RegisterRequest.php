<?php
declare(strict_types=1);

namespace App\Http\Requests;

use App\Constants\RequestKeys;

final readonly class RegisterRequest {
    public function __construct(
        public string $username,
        public string $email,
        public string $password,
        public string $birthDate,
        public string $birthTime,
        public string $timezone
    ) {}

    public static function fromGlobals(): self {
        return new self(
            username: trim($_POST[RequestKeys::USERNAME] ?? ''),
            email: trim($_POST[RequestKeys::EMAIL] ?? ''),
            password: $_POST[RequestKeys::PASSWORD] ?? '',
            birthDate: ($_POST[RequestKeys::BIRTH_DATE] ?? ''),
            birthTime: trim($_POST[RequestKeys::BIRTH_TIME] ?? ''),
            timezone: trim($_POST[RequestKeys::TIMEZONE] ?? '')
        );
    }

    public function isValid(): bool {
        return $this->username === '' ||
            $this->email === '' ||
            $this->password === '' ||
            $this->birthDate === '' ||
            $this->birthTime === '' ||
            $this->timezone === '';
    }
}