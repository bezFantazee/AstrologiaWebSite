<?php
declare(strict_types=1);
namespace App\Services;

use App\Repositories\UserRepository;
use RuntimeException;

class AuthService {
    public function __construct(
        private UserRepository $userRepository
    ) {}

    public function login(
        string $email,
        string $password
    ): ?array {
        $user = $this->userRepository->findByEmail($email);

        if ($user === null) {
            return null;
        }

        if (!password_verify($password, $user['password'])) {
            return null;
        }

        session_regenerate_id(true);

        $_SESSION['user_id'] = (int) $user['id'];

        return $user;
    }

    public function register(
        string $username,
        string $email,
        string $password,
        string $birthDatetime,
        string $timezone,
        float $timezoneOffset,
        ?int $axisId
    ): int {
        if ($this->userRepository->findByEmail($email) !== null) {
            throw new RuntimeException(
                'Email уже существует'
            );
        }

        $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $userId = $this->userRepository->create(
            $username,
            $email,
            $passwordHash,
            $birthDatetime,
            $timezone,
            $timezoneOffset,
            $axisId
        );

        $_SESSION['user_id'] = $userId;
        $_SESSION['success_message'] =
            'Регистрация прошла успешно!';

        return $userId;
    }
}