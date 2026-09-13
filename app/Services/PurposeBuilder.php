<?php

declare(strict_types=1);

namespace App\Services;

use App\Constants\Database\PurposeKeys;

final class PurposeBuilder {
    public function build(array $rows): array {
        $structuredResult = [];
        foreach ($rows as $row) {
            $nodeId = $row[PurposeKeys::NODE_ID];

            if(!isset($structuredResult[$nodeId])) {
                $structuredResult[$nodeId] = [
                    'title' => $row[PurposeKeys::TITLE],
                    'description' => $row[PurposeKeys::DESCRIPTION],
                    'conclusion' => $row[PurposeKeys::CONCLUSION],
                    'traits' => []
                ];
            }

            if (!empty($row[PurposeKeys::CONTENT])) {
                $structuredResult[$nodeId]['traits'] [] = $row[PurposeKeys::CONTENT];
            }
        }

        return array_values($structuredResult);
    }
}