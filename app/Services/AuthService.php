<?php
declare(strict_types=1);
namespace App\Services;

use App\Repositories\UserRepository;
use App\Constants\SessionKeys;
use App\Constants\Database\UserKeys;
use App\DTO\LoginResult;
use App\DTO\RegisterResult;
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
    ): ?LoginResult {
        $user = $this->authenticate($email, $password);

        if ($user === null) {
            return null;
        }

        $this->startSession($user);

        return $this->buildLoginResult($user);
    }

    public function register(
        string $username,
        string $email,
        string $password,
        string $birthDate,
        string $birthTime,
        string $timezone,
        ?int $axisId
    ): RegisterResult {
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

        return new RegisterResult($userId);
    }

    private function authenticate(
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

        return $user;
    }

    private function startSession(array $user): void
    {
        $this->session->regenerate();

        $this->session->set(
            SessionKeys::USER_ID,
            (int) $user[UserKeys::ID]
        );
    }

    private function restorePurposeToSession(array $user): array
    {
        $axisId = $this->session->get(SessionKeys::AXIS_ID);
        $birthDatetime = $this->session->get(SessionKeys::BIRTH_DATETIME);

        $savedAxisId = $user[UserKeys::AXIS_ID] ?? null;
        $savedBirthDatetime = $user[UserKeys::BIRTH_DATETIME] ?? null;

        if ($axisId === null && $savedAxisId !== null) {
            $axisId = (int) $savedAxisId;

            $this->session->set(
                SessionKeys::AXIS_ID,
                $axisId
            );
        }

        if ($birthDatetime === null && $savedBirthDatetime !== null) {
            $birthDatetime = $savedBirthDatetime;

            $this->session->set(
                SessionKeys::BIRTH_DATETIME,
                $birthDatetime
            );
        }

        return [
            'axis_id' => $axisId,
            'birth_datetime' => $birthDatetime,
        ];
    }

    private function buildLoginResult(array $user): LoginResult
    {
        $savedAxisId = $user[UserKeys::AXIS_ID] ?? null;

        $purposeData = $this->restorePurposeToSession($user);

        $axisId = $purposeData['axis_id'];
        $birthDatetime = $purposeData['birth_datetime'];

        $needConfirm =
            $savedAxisId !== null &&
            $axisId !== null &&
            (int) $savedAxisId !== (int) $axisId;

        return new LoginResult(
            userId: (int) $user[UserKeys::ID],
            axisId: $axisId !== null ? (int) $axisId : null,
            birthDatetime: $birthDatetime,
            needConfirm: $needConfirm
        );
    }
}