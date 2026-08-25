<?php

declare(strict_types=1);

$emailFromLogin = $_GET['email'] ?? '';

$birthDatetime = $_SESSION['birth_datetime'] ?? null;

$birthDate = '';
$birthTime = '';

if ($birthDatetime !== null) {

    $date = new DateTime($birthDatetime);

    $birthDate = $date->format('Y-m-d');
    $birthTime = $date->format('H:i');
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
            <form id="registerForm">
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
                value="<?=  htmlspecialchars($emailFromLogin) ?>"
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

            <div
                id="register-error-container"
                style="display: none;"
            >

                <p
                    class="base-text"
                    id="register-error-message"
                ></p>

            </div>
        </div>
    </div>

    <script type="module" src="http://localhost:5173/js/register.js"></script>
    <script type="module" src="http://localhost:5173/js/forms.js"></script>
    <link rel="stylesheet" href="http://localhost:5173/style/main.css">
    <link rel="stylesheet" href="http://localhost:5173/style/auth/base.css">
</body>
</html>