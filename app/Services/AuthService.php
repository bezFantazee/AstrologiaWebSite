<?php
declare(strict_types=1);
namespace App\Services;

use App\Repositories\UserRepository;
use App\Constants\SessionKeys;
use App\Constants\Database\UserKeys;
use DateTimeZone;
use DateTime;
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

        if (!password_verify($password, $user[UserKeys::PASSWORD])) {
            return null;
        }

        session_regenerate_id(true);

        $_SESSION[SessionKeys::USER_ID] = (int) $user[UserKeys::ID];

        return $user;
    }

    public function resolveLoginPurpose(array $user): array {
        $savedAxisId = $user[UserKeys::AXIS_ID] ?? null;
        $savedBirthDatetime = $user[UserKeys::BIRTH_DATETIME] ?? null;

        $newAxisId = $_SESSION[SessionKeys::AXIS_ID] ?? null;
        $newBirthDatetime = $_SESSION[SessionKeys::BIRTH_DATETIME] ?? null;

        $needConfirm =
            $savedAxisId !== null &&
            $newAxisId !== null &&
            (int) $savedAxisId !== (int) $newAxisId;

        if ($newAxisId === null && $savedAxisId !== null) {
            $_SESSION[SessionKeys::AXIS_ID] = (int) $savedAxisId;
            $newAxisId = (int) $savedAxisId;
        }

        if (
            $newBirthDatetime === null &&
            $savedBirthDatetime !== null
        ) {
            $_SESSION[SessionKeys::BIRTH_DATETIME] =
                $savedBirthDatetime;

            $newBirthDatetime = $savedBirthDatetime;
        }

        return [
            'axis_id' => $newAxisId,
            'birth_datetime' => $newBirthDatetime,
            'need_confirm' => $needConfirm,
        ];
    }

    public function register(
        string $username,
        string $email,
        string $password,
        string $birthDate,
        string $birthTime,
        string $timezone,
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

        $fullDatetime = $birthDate . ' ' . $birthTime . ':00';

        $tzObject = new DateTimeZone($timezone);
        $datetimeObject = new DateTime(
            $fullDatetime,
            $tzObject
        );

        $timezoneOffset = $tzObject->getOffset($datetimeObject) / 3600;

        $userId = $this->userRepository->create(
            $username,
            $email,
            $passwordHash,
            $fullDatetime,
            $timezone,
            $timezoneOffset,
            $axisId
        );

        $_SESSION[SessionKeys::USER_ID] = $userId;
        $_SESSION[SessionKeys::SUCCES_MESSAGE] =
            'Регистрация прошла успешно!';

        return $userId;
    }
}