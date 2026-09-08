import { renderPurpose } from './ui.js';

document.addEventListener("DOMContentLoaded", async () => {
    const profilePurposeText = document.getElementById('purpose-text');
    if(!profilePurposeText){
        console.log("Место для вставки предназначения не найдено");
        return;
    } 

    try {
        const response = await fetch('/astrologiaWebSite/api/purpose/get');
        if (!response.ok) {
            throw new Error(`Ошибка сервера: ${response.status}`);
        }

        const data = await response.json();

        if (data.success) {
            const html = renderPurpose(data.data);

            profilePurposeText.innerHTML = html;
        } else {
            const html = `<p class="base-text">${data.error}</p>`;
            profilePurposeText.innerHTML = html;
        }

    } catch (error) {
        console.error("Ошибка загрузки профиля:", error);
        profilePurposeText.innerHTML = `<p class="base-text">Не удалось загрузить данные. Попробуйте позже.</p>`;
    }

    //кнопка Выйти из профиля
    const logoutButton = document.querySelector('#logoutButton');

    logoutButton?.addEventListener('click', async () => {
        try {
            const response = await fetch('/astrologiaWebSite/api/logout', {
                method: 'POST'
            });

            const data = await response.json();

            if (data.success) {
                window.location.href =
                    '/astrologiaWebSite/index.php?page=main';
            }
        } catch (error) {
            console.error('Ошибка выхода:', error);
        }
    });
});