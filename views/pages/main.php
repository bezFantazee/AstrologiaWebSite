<main>
    <div class="container">
            <section id="about" class="main-text-section">
                <h2 class="base-title main-text-section-title hidden">Что такое предназначение</h2>
                <p class="base-text main-text-section-text hidden">
                    Предназначение в западной астрологии - это уникальный набор задач, которым душа пришла научиться в этой жизни для гармоничного развития. Когда вы игнорируете этот вектор, возникают чуство тупика и нехватка энергии, но следование натальной карте открывает путь к истинной самореализации и ресурсам.
                </p>
            </section>

            <section id="calculator" class="interactive-card-section">
                <div class="card interactive-card hidden">
                    <h2 class="base-title card-title">Найдите свое предназначение</h2>
                    <form id="purposeForm" method="post">
                            <label for="birthdate" class="base-text interactive-card-label">Дата рождения:</label><br>
                            <input id="birthdate" class="base-form input-form input-date-form interactive-card-input-form" name="birthdate" autocomplete="off" placeholder="Введите дату рождения..."><br>

                            <label for="birthtime" class="base-text interactive-card-label">Время рождения:</label><br>
                            <input id="birthtime" class="base-form input-form input-time-form interactive-card-input-form" type="text" name="birthtime" required placeholder="Введите дату рождения..."><br>

                            <label for="timezone" class="base-text interactive-card-label">Часовой пояс:</label><br>
                            <select id="timezone" class="base-form select-form interactive-card-select-form" id="timezone" name="timezone"></select><br><br>
                            <button id="getPurposeBtn" class="interactive-card-button card-button button" type="submit">Расчитать</button>
                    </form>
                    <button class="button save-purpose-button" id="auth-button">Сохранить в профиль</button>
                </div>

                <div id="purpose-result" class="purpose-result">
                </div>
                <div id="go-auth-modal" class="go-auth-modal base-text">
                        <svg id = "auth-close-btn" class="auth-modal-close-button" width="14" height="14" viewBox="0 0 548 548" fill="#CE968E" xmlns="http://www.w3.org/2000/svg">
                            <path d="M523 25L25 523M25 25L185.071 185.071M274 274L523 523" stroke="#CE968E" stroke-width="50" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <?php include __DIR__ . '/../partials/auth-modal.php'; ?>
                </div>

                <div id="card-moon" class="interactive-card-moon">
                    <span class="moon-arrow"></span>
                    <p class="base-text moon-text">Это луна типа</p>
                </div>
            </section>
            
            <div class="services-section hidden">
                <p class="base-text services-text">Для получения подробного разбора, ознакомьтесь со списком предлагаемых услуг</p>

                <a href="/index.php?page=services" class="button services-button">Перейти к услугам</a>
            </div>
        </div>
</main>
