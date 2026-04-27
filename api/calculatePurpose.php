<?php
session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../core/SwissEphemeris.php';
require_once __DIR__ . '/../services/axisService.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "success" => false,
        "error" => "Invalid method"
    ]);
    exit;
}

try {

    $birthdate = $_POST["birthdate"] ?? null;
    $birthtime = $_POST["birthtime"] ?? null;
    $full_tz = $_POST["timezone"] ?? null;

    if (!$birthdate || !$birthtime) {
        throw new Exception("Введите дату и время");
    }

    if (!$full_tz) {
        throw new Exception("Выберите часовой пояс");
    }

    $date = new DateTime($birthdate);
    $time = DateTime::createFromFormat('H:i', $birthtime);

    $timezone = new DateTimeZone($full_tz);

    $datetime = new DateTime($birthdate . ' ' . $birthtime, $timezone);
    $offset = $timezone->getOffset($datetime) / 3600;

    $swe = new SwissEphemeris();

    $apiResult = $swe->getTrueNode(
        (int)$date->format('Y'),
        (int)$date->format('m'),
        (int)$date->format('d'),
        (int)$time->format('H'),
        (int)$time->format('i'),
        $offset
    );

    $southSign = $apiResult["south_sign"];
    $northSign = $apiResult["north_sign"];

    $stmt = $pdo->prepare("SELECT id FROM signs WHERE name = ?");
    $stmt->execute([$southSign]);
    $southSignId = $stmt->fetchColumn();

    $stmt->execute([$northSign]);
    $northSignId = $stmt->fetchColumn();

    if (!$southSignId || !$northSignId) {
        throw new Exception("Знак не найден в базе данных");
    }

    $stmt = $pdo->prepare("
        SELECT id 
        FROM axis 
        WHERE south_sign_id = ? AND north_sign_id = ?
    ");
    $stmt->execute([$southSignId, $northSignId]);
    $axis_id = $stmt->fetchColumn();

    if (!$axis_id) {
        throw new Exception("Ось не найдена");
    }

    $_SESSION['axis_id'] = $axis_id;
    $_SESSION['birth_datetime'] = $birthdate . ' ' . $birthtime . ':00';

    $response = getAxisPurpose($pdo, $axis_id, $southSign, $northSign);

    echo json_encode([
        "success" => true,
        "data" => $response
    ]);

} catch (Exception $e) {

    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}

exit;