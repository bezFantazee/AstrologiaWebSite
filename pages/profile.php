<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . './../db.php';
require_once __DIR__ . '/../services/axisService.php';

if(!isset($_SESSION['user_id'])) {
    header("LOcation: login.php");
    exit();
}

$stmt = $pdo->prepare("SELECT username, email, birth_datetime, timezone_name FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<main>
    <div class="container profile-container">
        <h1 id="profile-info" class="base-title profile-title hidden">Профиль пользователя</h1>

        <section class="profile-information hidden">
            <p class="base-text">Привет, <?= htmlspecialchars($user['username'] ?? 'Гость') ?></p>
            <p class="base-text">Email: <?= htmlspecialchars($user['email'] ?? '') ?></p>
            <p class="base-text">Дата рождения: <?= htmlspecialchars($user['birth_datetime'] ?? 'Не указана') ?></p>
            <p class="base-text">Часовой пояс: <?= htmlspecialchars($user['timezone_name'] ?? 'Не установлен') ?></p>
        </section>
        
        <section id="purpose" class="profile-purpose hidden">
            <h2 class="base-title profile-title hidden">Ваше предназначение</h2>
            <div id="purpose-text" class="profile-purpose-text">Загрузка предназначения...</div>
        </section>
        <a class="button hidden" href="core/logout.php">Выйти</a>

        <script type="module" src="http://localhost:5173/js/profile.js"></script>
        <link rel="stylesheet" href="http://localhost:5173/style/main.css">
    </div>
</main>