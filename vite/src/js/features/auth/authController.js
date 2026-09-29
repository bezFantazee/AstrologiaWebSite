import { getPurposeStatus } from '../../core/api/purposeApi.js';
import { handleAxisLogic } from '../purpose/purposeSaver.js';
import { logout } from '../../core/api/authApi.js';

import { initLoginForm } from './loginForm.js';
import { initRegistrationForm } from './registrationForm.js';

export function initAuthController() {
    initLoginForm(handleLoginSuccess);

    initRegistrationForm(handleRegistrationSuccess);

    initAuthButton();

    initAuthModal();

    initLogout();
}

function handleLoginSuccess(data) {
    handleAxisLogic(data.data);
}

function handleRegistrationSuccess() {
    window.location.href = '/profile';
}

async function initAuthButton() {
    const authButton = document.getElementById('auth-button');

    if (!authButton) {
        return;
    }

    authButton.addEventListener(
        'click',
        checkAuthState
    );
}

async function checkAuthState() {
    try {
        const data = await getPurposeStatus();

        if (!data.success && data.auth_required) {
            openAuthModal();
            hidePurposeResult();

            return;
        }

        if (data.success) {
            handleAxisLogic(data.data);
        }
    } catch (error) {
        if (
            error.status === 401 &&
            error.data?.auth_required
        ) {
            openAuthModal();
            hidePurposeResult();

            return;
        }

        console.error(
            'Ошибка проверки авторизации:',
            error
        );
    }
}

function initAuthModal() {
    document.addEventListener( 'click', (event) => {
        if (event.target.closest('#auth-close-btn')) {
            closeAuthModal();
        }

        if (event.target.closest('#closeBtn')) {
            closeAuthModal();
        }

        if (event.target.classList.contains('modal-overlay')) {
            closeAuthModal();
        }
        
    });
}

function openAuthModal() {
    const modal = document.getElementById('go-auth-modal');

    if (modal) {
        modal.classList.add('active');
    }
}

function closeAuthModal() {
    const modal = document.getElementById('go-auth-modal');

    const purposeResult = document.getElementById('pupose-result');

    if (modal) {
        modal.classList.remove('active');
    }

    if (purposeResult) {
        purposeResult.style.display = 'block';
    }
}

function hidePurposeResult() {
    const purposeResult = document.getElementById('purpose-result');

    if (purposeResult) {
        purposeResult.style.display = 'none';
    }
}

function initLogout() {
    const logoutButton = document.getElementById('logoutButton');

    if (!logoutButton) {
        return;
    }

    logoutButton.addEventListener('click', async () => {
        try {
            const data = await logout();

            if(data.success) {
                window.location.href = '/';
            }
        } catch (error) {
            console.error(
                    'Ошибка выхода:',
                    error
                );
        }
    })
}