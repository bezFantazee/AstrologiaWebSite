<?php
declare(strict_types=1);
namespace App\Http;

use App\Constants\ResponseKeys;

class Response {
    public static function json(
        array $data,
        int $status = 200
    ): never {
        http_response_code($status);

        header(
            'Content-Type: application/json; charset=utf-8'
        );

        echo json_encode(
            $data,
            JSON_UNESCAPED_UNICODE
        );

        exit;
    }

    public static function success(
        mixed $data = null,
        int $status = 200
    ): never {
        self::json([
            ResponseKeys::SUCCESS => true,
            ResponseKeys::DATA => $data,
            ResponseKeys::ERROR => null
        ], $status);
    }

    public static function error(
        string $message,
        int $status = 400,
        array $meta = []
    ): never {
        self::json([
            ResponseKeys::SUCCESS => false,
            ResponseKeys::DATA => null,
            ResponseKeys::ERROR => $message,
            ...$meta
        ], $status);
    }
}