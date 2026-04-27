<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require __DIR__ . './../db.php';

$emailFormLogin = $_GET['email'] ?? '';
//получаем дату рождения из формы
$newBirthDatetime = $_SESSION['birth_datetime'] ?? null;

$datetime_str = "2026-04-17 12:00:00";
$date_obj = new DateTime($datetime_str);

$birthDate = $date_obj->format('Y-m-d');
$birthTime = $date_obj->format('H:i');

if ($_SERVER['REQUEST_METHOD']=='POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $birthdate = $_POST['birthdate'];
    echo "1^{$birthdate}";
    $birthtime = $_POST['birthtime'];
    $timezone_name = $_POST['timezone'];


    //проверка есть ли email
    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);

    if($check->fetch()) {
        die("Email уже существует");
    }

    //форматируем дату и временную зону
    $full_datetime = trim($birthdate) . ' ' . trim($birthtime) . ':00';
    echo "\n2: {$full_datetime}";

    $tz_object = new DateTimeZone($timezone_name);
    $datetime_object = new DateTime($full_datetime, $tz_object);
    $offset = $tz_object->getOffset($datetime_object) / 3600;

    //получаем предназначение
    $newAxisId = $_SESSION['axis_id'] ?? null;

    //вставка пользователя
     $stmt = $pdo->prepare("
        INSERT INTO users (username, email, password, birth_datetime, timezone_name, timezone_offset, axis_id)
        VALUES (?, ?, ?, ?, ?, ?, ?)
     ");

     $stmt->execute([$username, $email, $password, $full_datetime, $timezone_name, $offset, $newAxisId]);
     $_SESSION['user_id'] = $pdo->lastInsertId();
     $_SESSION['success_message'] = "Регистрация прошла успешно!";

     header("Location: /astrologiaWebSite/index.php?page=profile");
     exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
</head>
<body>
    <div class="container">
        <div class="card auth-card">
            <h2 class="base-title card-title">Регистрация</h2>
            <form action="register.php" method="post"
            enctype="multipart/form-data">
                <label class="base-text auth-card-label" for="username">Имя пользователя:</label>
                <input 
                class="base-form input-form auth-card-input" 
                type="text" 
                id="username" 
                name="username"
                placeholder="Введите имя..."
                required>
                <br>

                <label class="base-text auth-card-label" for="email">Электронная почта:</label>
                <input 
                class="base-form input-form auth-card-input" 
                type="email" 
                id="email" 
                name="email" 
                value="<?=  htmlspecialchars($emailFormLogin) ?>"
                placeholder="Введите адрес электронной почты..."
                required>
                <br>

                <label class="base-text auth-card-label" for="password">Пароль:</label>
                <input 
                class="base-form input-form auth-card-input" 
                type="password" 
                id="password"
                name="password" 
                placeholder="Введите пароль..."
                required>
                <br>
                
                <label for="birthdate" class="base-text auth-card-label">Дата рождения:</label>
                <input 
                class="base-form input-form input-date-form auth-card-input" 
                type="text"
                name="birthdate"
                value = "<?= htmlspecialchars($birthDate) ?>"
                autocomplete="off" 
                placeholder="Введите дату рождения..."
                required>
                <br>

                <label for="birthtime" class="base-text auth-card-label">Время рождения:</label>
                <input 
                class="base-form input-form input-time-form auth-card-input" 
                type="text" 
                name="birthtime" 
                value="<?= htmlspecialchars($birthTime) ?>"
                required 
                placeholder="Введите время рождения...">
                <br>

                <label for="timezone" class="base-text auth-card-label">Часовой пояс:</label>
                <select 
                class="base-form select-form auth-card-input" 
                id="timezone" 
                name="timezone"></select><br>
                <button class="button card-button" type="submit"
                name="register">Зарегистрироваться</button>
            </form>

            <?php if(isset($_SESSION['success_message'])): ?>
                <div class="base-text">
                    <?=  htmlspecialchars($_SESSION['success_message']) ?>
                    <?php unset($_SESSION['success_message']); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script type="module" src="http://localhost:5173/js/auth.js"></script>
    <script type="module" src="http://localhost:5173/js/forms.js"></script>
    <link rel="stylesheet" href="http://localhost:5173/style/main.css">
    <link rel="stylesheet" href="http://localhost:5173/style/auth/base.css">
</body>
</html>