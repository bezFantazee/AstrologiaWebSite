import { register } from '../../core/api/authApi.js';
import { showPurposeError } from '../purpose/purposeRenderer.js';

export function initRegistrationForm(onSuccess) {
    const form = document.getElementById('registerForm');

    if(!form) {
        return;
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const formData = new FormData(form);

        try {
            const data = await register(formData);

            if(data.success) {
                onSuccess(data);
                return;
            }

            showPurposeError(data.error);
        } catch (error) {
            console.error(
                'Ошибка регистрации:',
                error
            );

            showRegistrationError(
                'Не удалось выполнить регистрацию'
            );
        }
    })
}

function showRegistrationError(message) {

    const errorContainer =
        document.getElementById(
            'register-error-container'
        );

    const errorMessage =
        document.getElementById(
            'register-error-message'
        );

    if (!errorContainer || !errorMessage) {
        return;
    }

    errorMessage.textContent = message;

    errorContainer.style.display = 'block';
}