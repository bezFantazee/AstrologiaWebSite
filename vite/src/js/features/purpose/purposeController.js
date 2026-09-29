import { calculatePurpose } from '../../core/api/purposeApi.js';
import {
    renderPurpose,
    showPurposeError
} from './purposeRenderer.js';

export function initPurposeController() {

    const form =
        document.getElementById('purposeForm');

    if (!form) {
        return;
    }

    form.addEventListener('submit', handleSubmit);
}

async function handleSubmit(event) {
    event.preventDefault();

    const form = event.currentTarget;

    const formData = new FormData(form);

    try {
        const data =
            await calculatePurpose(formData);

        const container =
            document.getElementById('purpose-result');

        const moon =
            document.getElementById('card-moon');

        const authBtn =
            document.getElementById('auth-button');

        if (!container || !moon || !authBtn) {
            return;
        }

        let isPurposeOpen = false;

        if (data.success) {

            const html =
                renderPurpose(data.data);

            container.innerHTML = html;

            container.classList.remove('active');
            container.style.maxHeight = '0px';

            isPurposeOpen = true;

            moon.classList.remove('is-collapsed');

            requestAnimationFrame(() => {

                const fullHeight =
                    container.scrollHeight;

                requestAnimationFrame(() => {

                    authBtn.classList.add('active');
                    container.classList.add('active');
                    moon.classList.add('active');

                    container.style.maxHeight =
                        fullHeight + 'px';

                    moon.classList.add('is-open');
                });
            });

        } else {
            showPurposeError(data.error);
        }

        initMoonToggle(
            moon,
            container,
            () => isPurposeOpen,
            value => {
                isPurposeOpen = value;
            }
        );

    } catch (error) {

        console.error(
            'Ошибка расчёта предназначения:',
            error
        );

        showPurposeError(
            'Ошибка соединения с сервером'
        );
    }
}

function initMoonToggle(
    moon,
    container,
    getIsOpen,
    setIsOpen
) {
    if (moon.dataset.initialized === 'true') {
        return;
    }

    moon.dataset.initialized = 'true';

    moon.addEventListener('click', () => {

        if (!container.innerHTML.trim()) {
            return;
        }

        if (getIsOpen()) {

            container.style.maxHeight = '0px';
            container.classList.remove('active');

            moon.classList.add('is-collapsed');
            moon.classList.remove('is-open');

            setIsOpen(false);

        } else {

            container.classList.add('active');

            container.style.maxHeight =
                container.scrollHeight + 'px';

            moon.classList.remove('is-collapsed');
            moon.classList.add('is-open');

            setIsOpen(true);
        }
    });
}