<?php
/*session_start();
require __DIR__ . './../db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];
        
        if (!empty($email) && !empty($password)){
        
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user || !password_verify($password, $user['password']) ) {
                $error = "Неверный email или пароль";
                echo json_encode( [
                    'success' => false,
                    'error' => $error
                ]);
                exit();
            } else {
                $_SESSION['user_id'] = $user['id'];
                
                //запись предназначения
                $userAxisId = $user['axis_id'] ?? null;
                $newAxisId = $_SESSION['axis_id'] ?? null;

                $userBirthDatetime = $user['birth_datetime'] ?? null;
                $newBirthDatetime = $_SESSION['birth_datetime'] ?? null;

                if (!empty($userAxisId)) {
                    $_SESSION['axis_id'] = $userAxisId;
                }

                if (!empty($userBirthDatetime)) {
                    $_SESSION['birth_datetime'] = $userBirthDatetime;
                }

                echo json_encode([
                    'success' => true,
                    'axis_id' => $newAxisId,
                    'birth_datetime' => $newBirthDatetime,
                    'need_confirm' => $userAxisId && $userAxisId != $newAxisId
                ]);

                exit();
            }
        }
   }

   $email = $_POST['email'] ?? '';*/
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,
    initial-scale=1.0">
    <link rel="stylesheet" href="http://localhost:5173/style/main.css">
    <link rel="stylesheet" href="http://localhost:5173/style/auth/base.css">
    <title>Авторизация</title>
</head>
<body>
<div class="container">
    <div class="card auth-card">
        <h2 class="base-title card-title">Авторизация</h2>
        <form id="loginForm" action="api/auth.php" method="post">
            <label class="base-text auth-card-label" for="email">Электронная почта:</label>
            <input 
            class="base-form input-form auth-card-input" 
            type="email" 
            id="email" 
            name="email" 
            value="<?= htmlspecialchars($email) ?>"
            placeholder="Введите адрес электронной почты..."
            required>
            <br>
            <label class="base-text auth-card-label" for="password">Пароль:</label>
            <input 
            class="base-form input-form auth-card-input" 
            type="password" 
            id="password"
            name="password"
            placeholder="Введите пароль.."
            required>
            <br>
            <button class="button card-button auth-card-button" type="submit" name="login">Войти</button>
            <div id="error-container" style="display:none;">
                <p class="base-text" id="error-message"></p>
                <p class="base-text">Нет аккаунта?<br><br>
                    <a class="button error-button" id="error-link" href="register.php">
                        Зарегистрироваться
                    </a>
                </p>
            </div>
        </form>
    </div>
</div>
    <script type="module" src="http://localhost:5173/js/auth.js"></script>
 </body>
</html>

