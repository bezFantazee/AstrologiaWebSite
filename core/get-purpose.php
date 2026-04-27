<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require __DIR__ . './../db.php';
require_once __DIR__ . '/../services/axisService.php';

header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Вы не авторизованы']);
    exit;
}

$stmt = $pdo->prepare("SELECT axis_id FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if ($user && $user['axis_id']) {
    $userAxisId = $user['axis_id'];
    //находимо недостающие данные
    $stmt = $pdo->prepare("SELECT south_sign_id, north_sign_id FROM axis WHERE id = ?");
    $stmt->execute([$userAxisId]);
    $axisData = $stmt->fetch(PDO::FETCH_ASSOC);

    if (! $axisData) {
        throw new Exception("Ось пользователя не найдена");
    }
    $southSignId = $axisData['south_sign_id'];
    $northSignId = $axisData['north_sign_id'];

    $stmt = $pdo->prepare("SELECT name FROM signs WHERE id = ?");
    $stmt->execute([$southSignId]);
    $southSignName = $stmt->fetchColumn();

    $stmt->execute([$northSignId]);
    $northSignName = $stmt->fetchColumn();

    //получаем предназначение
    $response = getAxisPurpose($pdo, $userAxisId, $southSignName, $northSignName);

    echo json_encode($response);
} else {
    $response = [
        'success' => false,
        'error' => "Предназначение еще не определено"
    ];
    echo json_encode($response);
}
    exit;