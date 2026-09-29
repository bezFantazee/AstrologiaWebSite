import { login } from '../../core/api/authApi.js';

export function initLoginForm(onSuccess) {
    const form  = document.getElementById('loginForm');

    if(!form) {
        return;
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const formData = new FormData(form);

        formData.append('login', '1');

        try {
            const data = await login(formData);
            
            if(data.success) {
                onSuccess(data);
                return;
            }

            showLoginError(
                data.error
            );
        } catch (error) {
            console.error(
                'Ошибка авторизации:',
                error
            );

            showLoginError(
                'Не удалось выполнить вход'
            );
        }
    });
}

function showLoginError(message) {
    const errorContainer = document.getElementById('error-container');

    const errorMessage = document.getElementById('error-message');

    if (!errorContainer || !errorMessage) {
        return;
    }

    errorMessage.textContent = message;

    errorContainer.style.display = 'block';


    const errorLink = document.getElementById('error-link');
    const emailInput = document.getElementById('email');

    if(errorLink && emailInput) {
        errorLink.href =
            `/register?email=${encodeURIComponent(
                emailInput.value
            )}`;
    }
}