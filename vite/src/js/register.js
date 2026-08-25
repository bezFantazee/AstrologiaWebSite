document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('registerForm');

    if(!form) {
        return;
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const formData = new FormData(form);

        try {
            const response = await fetch(
                '/astrologiaWebSite/api/register.php',
                {
                    method: 'POST',
                    body: formData
                }
            );

            const data = await response.json();

            if(data.success) {
                window.location.href = 
                '/astrologiaWebSite/index.php?page=profile';
                return;
            }

            showError(data.error);
        } catch (error) {
            showError(
                'Не удалось выполнить регистрацию'
            );
        }
    });

    function showError(message) {
        const errorContainer = document.getElementById(
            'register-error-container'
        );

        const errorMessage = document.getElementById(
            'register-error-message'
        );

        if (!errorContainer || !errorMessage) {
            return;
        }

        errorMessage.textContent = message;

        errorContainer.style.display = 'block';
    }
});