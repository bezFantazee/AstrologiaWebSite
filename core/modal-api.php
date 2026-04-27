<?php
session_start();

require __DIR__ . './../db.php';

$is_logged_in = isset($_SESSION['user_id']);

if (!$is_logged_in) {
    echo json_encode([
        'success' => false, 
        'auth_required' => true
    ]);
    exit;
}
//ищем пользователя
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

//запись предназначения
$userAxisId = $user['axis_id'] ?? null;
$newAxisId = $_SESSION['axis_id'] ?? null;

$newBirthDatetime = $_SESSION['birth_datetime'] ?? null;

if (!empty($userAxisId)) {
    $_SESSION['axis_id'] = $userAxisId;
}

echo json_encode([
    'success' => true,
    'is_logged_in' => true,
    'axis_id' => $newAxisId,
    'birth_datetime' => $newBirthDatetime,
    'need_confirm' => $userAxisId && $userAxisId != $newAxisId
]);

exit;
?>