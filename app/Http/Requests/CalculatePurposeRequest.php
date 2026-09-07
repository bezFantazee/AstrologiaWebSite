<?php
declare(strict_types=1);

namespace App\Http\Requests;

use App\Constants\RequestKeys;

final readonly class CalculatePurposeRequest {
    public function __construct(
        public string $birthDate,
        public string $birthTime,
        public string $timezone
    ) {}

    public static function fromGlobals(): self {
        return new self(
            birthDate: $_POST[RequestKeys::BIRTH_DATE] ?? '',
            birthTime: $_POST[RequestKeys::BIRTH_TIME] ?? '',
            timezone: $_POST[RequestKeys::TIMEZONE] ?? ''
        );
    }

    public function isValid(): bool {
        return $this->birthDate === '' 
        || $this->birthTime === ''
        || $this->timezone === '';
    }
}