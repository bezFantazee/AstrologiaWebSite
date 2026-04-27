<?php
require __DIR__ . '/../db.php';

$stmt = $pdo->prepare("SELECT username, email, birth_datetime, timezone_name FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<div class="go-profile-modal">
    <p class="base-text">Добрый день, <?= htmlspecialchars($user['username'] ?? 'Гость') ?></p>
    <p class="base-text">Email: <?= htmlspecialchars($user['email'] ?? '') ?></p>
    <a href="index.php?page=profile" class="button">Перейти в профиль</a>
</div>