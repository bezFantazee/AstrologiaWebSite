<?php
function getAxisPurpose(PDO $pdo, int $axis_id, string $southSign = '', string $northSign = ''): array
{
    //Получаем предназнеачение
        $stmt = $pdo->prepare("
            SELECT
                n.id as node_id,
                n.type,
                n.title,
                n.description,
                n.conclusion,
                t.content
            FROM axis a
            JOIN nodes n ON n.axis_id = a.id
            LEFT JOIN traits t ON t.node_id = n.id
            WHERE a.id = ?
            ORDER BY n.id, t.id
        ");

        $stmt->execute([$axis_id]);
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        //структурируем ответ
        $structuredResult = [];
        foreach ($result as $row) {
            $nodeId = $row['node_id'];

            if(!isset($structuredResult[$nodeId])) {
                $structuredResult[$nodeId] = [
                    'title' => $row['title'],
                    'description' => $row['description'],
                    'conclusion' => $row['conclusion'],
                    'traits' => []
                ];
            }

            if ($row['content']) {
                $structuredResult[$nodeId]['traits'] [] = $row['content'];
            }
        }

        //добавляем недостающие элементы к результату
        return 
        $response = [
            'success' => true,
            'southSign' => $southSign,
            'northSign' => $northSign,
            'data' => array_values($structuredResult)
        ];
}