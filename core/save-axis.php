<?php
session_start();
require __DIR__ . './../db.php';

$data = json_decode(file_get_contents("php://input"), true);

$stmt = $pdo->prepare("UPDATE users SET axis_id = ?, birth_datetime = ? WHERE id = ?");
$stmt->execute([$data['axis_id'], $data['birth_datetime'], $_SESSION['user_id']]);

$_SESSION['axis_id'] = $data['axis_id'];
echo json_encode(['success' => true]);