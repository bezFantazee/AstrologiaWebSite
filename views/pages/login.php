<div class="container">
    <div class="card auth-card">
        <h2 class="base-title card-title">Авторизация</h2>
        <form id="loginForm">
            <label class="base-text auth-card-label" for="email">Электронная почта:</label>
            <input 
            class="base-form input-form auth-card-input" 
            type="email" 
            id="email" 
            name="email" 
            value="<?= htmlspecialchars($email ?? '') ?>"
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
                    <a class="button error-button" id="error-link" href="index.php?page=register">
                        Зарегистрироваться
                    </a>
                </p>
            </div>
        </form>
    </div>
</div>
<script type="module" src="http://localhost:5173/js/auth.js"></script>

