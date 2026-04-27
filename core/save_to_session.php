<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    if($data) {
        $_SESSION['pending_astrology_data'] = $data;
        echo json_encode(['success' => true]);
    }
}