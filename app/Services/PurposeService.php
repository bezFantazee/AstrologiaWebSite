<?php
declare(strict_types=1);
namespace App\Services;

use App\Repositories\PurposeRepository;
use App\Repositories\UserRepository;
use App\Constants\EphemerisKeys;
use App\Contracts\EphemerisInterface;
use App\DTO\PurposeResult;
use App\Http\Session\PurposeSession;
use DateTime;
use DateTimeZone;
use Exception;

class PurposeService {
    public function __construct(
        private EphemerisInterface $ephemeris,
        private PurposeRepository $purposeRepository,
        private UserRepository $userRepository,
        private PurposeSession $purposeSession,

        private PurposeBuilder $purposeBuilder,
        private AxisService $axisService
    ) {}

    public function calculate(
        string $birthDate,
        string $birthTime,
        string $timezone
    ): PurposeResult {
        $apiResult = $this->calculateEphemeris(
            $birthDate,
            $birthTime,
            $timezone
        );

        $southSign = $apiResult[EphemerisKeys::SOUTH_SIGN];
        $northSign = $apiResult[EphemerisKeys::NORTH_SIGN];

        $axisId = $this->axisService->findBySigns($southSign, $northSign);

        if (!$axisId) {
            throw new Exception("Ось не найдена");
        }

        $this->saveCalculationToSession(
            $axisId,
            $birthDate,
            $birthTime
        );

        $purpose = $this->getPurpose($axisId);

        return new PurposeResult(
            southSign: $southSign,
            northSign: $northSign,
            purpose: $purpose
        );
    }

    public function getForUser(int $userId): PurposeResult {
        $axisId = $this->userRepository->findAxisIdById($userId);

        if ($axisId === null) {
            throw new Exception('Предназначение еще не определено');
        }
        
        $signs = $this->axisService->getSigns($axisId);

        $purpose = $this->getPurpose($axisId);

        return new PurposeResult(
            southSign: $signs->southSign,
            northSign: $signs->northSign,
            purpose: $purpose);
    }

    public function saveToProfile(int $axisId, string $birthDatetime, int $userId): void {
        $this->userRepository->updatePurpose($axisId, $birthDatetime, $userId);
    }

    public function getSaveStatus(int $userId): ?int {
        return $this->userRepository->findAxisIdById($userId);
    }

    private function getPurpose(int $axisId): array {
        $rows = $this->purposeRepository->findByAxisId($axisId);

        $purpose = $this->purposeBuilder->build($rows);

        return $purpose;
    }

    private function calculateEphemeris(
        string $birthDate,
        string $birthTime,
        string $timezone
    ): array {
        $date = new DateTime($birthDate);

        $time = DateTime::createFromFormat('H:i', $birthTime);

        if ($time === false) {
            throw new Exception('Некорректное время');
        }

        $timezoneObject = new DateTimeZone($timezone);

        $datetime = new DateTime(
            $birthDate . ' ' . $birthTime,
            $timezoneObject
        );

        $offset = $timezoneObject->getOffset($datetime) / 3600;

        return $this->ephemeris->getTrueNode(
            (int) $date->format('Y'),
            (int) $date->format('m'),
            (int) $date->format('d'),
            (int) $time->format('H'),
            (int) $time->format('i'),
            $offset
        );
    }

    private function saveCalculationToSession(
        int $axisId,
        string $birthDate,
        string $birthTime
    ): void {
        $this->purposeSession->setAxisId($axisId);

        $this->purposeSession->setBirthDatetime(
            $birthDate . ' ' . $birthTime . ':00'
        );
    }
}