<?php
declare(strict_types=1);

namespace App\Http\Session;

use App\Constants\SessionKeys;

final class PurposeSession {
    public function __construct(
        private SessionManager $session
    ) {}

    public function getAxisId(): ?int
    {
        $axisId = $this->session->get(
            SessionKeys::AXIS_ID
        );

        return $axisId !== null
            ? (int) $axisId
            : null;
    }

    public function setAxisId(int $axisId): void
    {
        $this->session->set(
            SessionKeys::AXIS_ID,
            $axisId
        );
    }

    public function getBirthDatetime(): ?string
    {
        return $this->session->get(
            SessionKeys::BIRTH_DATETIME
        );
    }

    public function setBirthDatetime(string $birthDatetime): void
    {
        $this->session->set(
            SessionKeys::BIRTH_DATETIME,
            $birthDatetime
        );
    }
}