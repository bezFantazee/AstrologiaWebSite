import {handleAxisLogic} from './savePurpose';

document.addEventListener("DOMContentLoaded", () => {

    document.addEventListener("click", async (event) => {
        if (event.target && event.target.id === 'auth-button' || event.target.closest('#auth-button')) {
            try {
                console.log('click');
                const response = await fetch('/astrologiaWebSite/api/purpose/status');
                const data = await response.json();
                console.log(data);

                if(!data.success && data.auth_required) {
                    console.log('ok');
                    document.getElementById('go-auth-modal').classList.add('active');
                    document.getElementById('purpose-result').style.display = 'none';
                }

                if(data.success) {
                    handleAxisLogic(data.data);
                }
            } catch (error) {
                console.log("Ошибка:", error);
            }
        }

        if (
            event.target && event.target.id === 'auth-close-btn' || event.target.closest('#auth-close-btn')
        ) {
            console.log("no ok");
            document.getElementById('go-auth-modal').classList.remove('active');
            document.getElementById('purpose-result').style.display = 'block';
        }

        if (event.target && (event.target.id === 'closeBtn' || event.target.closest('#closeBtn'))) {
            console.log("no ok");
            document.getElementById('go-auth-modal').classList.remove('active');
            document.getElementById('purpose-result').style.display = 'block';
        }

        if (event.target && event.target.classList.contains('modal-overlay')) {
            console.log("no ok");
            document.getElementById('go-auth-modal').classList.remove('active');
            document.getElementById('purpose-result').style.display = 'block';
        }
    });


    //работа с формой авторизации
    const form = document.getElementById('loginForm');

    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(form);
            formData.append('login', '1');

            const response = await fetch('/astrologiaWebSite/api/auth', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                handleAxisLogic(data.data);
            } else {
                // Находим элементы
                const errorContainer = document.getElementById('error-container');
                const errorMessage = document.getElementById('error-message');
                const errorLink = document.getElementById('error-link');
                const emailInput = document.getElementById('email');

                // Подставляем текст ошибки (Неверный email или пароль)
                errorMessage.innerText = data.error;

                // Формируем ссылку на регистрацию с email, чтобы пользователю не вводить его снова
                errorLink.href = 
                    `/astrologiaWebSite/index.php?page=register&email=${encodeURIComponent(emailInput.value)}`;

                // Показываем блок с ошибкой
                errorContainer.style.display = 'block';
                        }
        });
    }
});