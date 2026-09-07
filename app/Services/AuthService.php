<?php
declare(strict_types=1);
namespace App\Services;

use App\Repositories\UserRepository;
use App\Constants\SessionKeys;
use App\Constants\Database\UserKeys;
use App\Http\Session\SessionManager;
use DateTimeZone;
use DateTime;
use RuntimeException;

class AuthService {
    public function __construct(
        private UserRepository $userRepository,
        private SessionManager $session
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

        $this->session->regenerate();

        $this->session->set(SessionKeys::USER_ID, (int) $user[UserKeys::ID]);

        return $user;
    }

    public function resolveLoginPurpose(array $user): array {
        $savedAxisId = $user[UserKeys::AXIS_ID] ?? null;
        $savedBirthDatetime = $user[UserKeys::BIRTH_DATETIME] ?? null;

        $newAxisId = $this->session->get(SessionKeys::AXIS_ID) ?? null;
        $newBirthDatetime = $this->session->get(SessionKeys::BIRTH_DATETIME) ?? null;

        $needConfirm =
            $savedAxisId !== null &&
            $newAxisId !== null &&
            (int) $savedAxisId !== (int) $newAxisId;

        if ($newAxisId === null && $savedAxisId !== null) {
            $this->session->set(SessionKeys::AXIS_ID, (int) $savedAxisId);
            $newAxisId = (int) $savedAxisId;
        }

        if (
            $newBirthDatetime === null &&
            $savedBirthDatetime !== null
        ) {
            $this->session->set(SessionKeys::BIRTH_DATETIME, $savedBirthDatetime);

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

        $this->session->set(SessionKeys::USER_ID, $userId);
        $this->session->set(SessionKeys::SUCCES_MESSAGE, 'Регистрация прошла успешно!');

        return $userId;
    }
}