<?php
declare(strict_types=1);
namespace App\Services;

use App\Repositories\UserRepository;
use App\Constants\Database\UserKeys;
use App\DTO\LoginPurposeData;
use App\DTO\LoginResult;
use App\DTO\RegisterResult;
use App\DTO\ResgistrationData;
use App\Http\Session\AuthSession;
use App\Http\Session\PurposeSession;
use DateTimeZone;
use DateTime;
use RuntimeException;

class AuthService {
    public function __construct(
        private UserRepository $userRepository,
        private AuthSession $authSession,
        private PurposeSession $purposeSession
    ) {}

    public function login(
        string $email,
        string $password
    ): ?LoginResult {
        $user = $this->authenticate($email, $password);

        if ($user === null) {
            return null;
        }

        $this->authSession->start((int) $user[UserKeys::ID]);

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

        $registrationData = $this->buildRegistrationData(
            $birthDate,
            $birthTime,
            $timezone
        );

        $userId = $this->userRepository->create(
            $username,
            $email,
            $passwordHash,
            $registrationData->fullDatetime,
            $registrationData->timezone,
            $registrationData->timezoneOffset,
            $axisId
        );

        $this->authSession->start($userId);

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


    private function restorePurposeToSession(array $user): LoginPurposeData
    {
        $axisId = $this->purposeSession->getAxisId();
        $birthDatetime = $this->purposeSession->getBirthDatetime();

        $savedAxisId = $user[UserKeys::AXIS_ID] ?? null;
        $savedBirthDatetime = $user[UserKeys::BIRTH_DATETIME] ?? null;

        if ($axisId === null && $savedAxisId !== null) {
            $axisId = (int) $savedAxisId;

            $this->purposeSession->setAxisId(
                $axisId
            );
        }

        if ($birthDatetime === null && $savedBirthDatetime !== null) {
            $birthDatetime = $savedBirthDatetime;

            $this->purposeSession->setBirthDatetime(
                $birthDatetime
            );
        }

        return new LoginPurposeData(
            axisId: $axisId !== null ? (int) $axisId : null,
            birthDatetime: $birthDatetime
        );
    }

    private function buildLoginResult(array $user): LoginResult
    {
        $savedAxisId = $user[UserKeys::AXIS_ID] ?? null;

        $purposeData = $this->restorePurposeToSession($user);

        $axisId = $purposeData->axisId;
        $birthDatetime = $purposeData->birthDatetime;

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

    private function buildRegistrationData(
        string $birthDate,
        string $birthTime,
        string $timezone
    ): ResgistrationData {
        $fullDatetime = $birthDate . ' ' . $birthTime . ':00';

        $tzObject = new DateTimeZone($timezone);

        $datetimeObject = new DateTime(
            $fullDatetime,
            $tzObject
        );

        $timezoneOffset = $tzObject->getOffset($datetimeObject) / 3600;

        return new ResgistrationData(
            fullDatetime: $fullDatetime,
            timezone: $timezone,
            timezoneOffset: $timezoneOffset
        );
    }
}