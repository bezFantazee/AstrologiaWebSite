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
        <button type="button" class="button hidden" id="logoutButton">
            Выйти
        </button>

        <script type="module" src="http://localhost:5173/js/profile.js"></script>
        <link rel="stylesheet" href="http://localhost:5173/style/main.css">
    </div>
</main>