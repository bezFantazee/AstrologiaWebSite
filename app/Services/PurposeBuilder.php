<?php

declare(strict_types=1);

namespace App\Services;

use App\DTO\PurposeDto;

final class PurposeBuilder
{
    /**
     * @param PurposeDto[] $rows
     */
    public function build(array $rows): array
    {
        $structuredResult = [];

        foreach ($rows as $row) {
            $nodeId = $row->nodeId;

            if (!isset($structuredResult[$nodeId])) {
                $structuredResult[$nodeId] = [
                    'title' => $row->title,
                    'description' => $row->description,
                    'conclusion' => $row->conclusion,
                    'traits' => []
                ];
            }

            if (!empty($row->content)) {
                $structuredResult[$nodeId]['traits'][] = $row->content;
            }
        }

        return array_values($structuredResult);
    }
}