import { initAuthController } from "../auth/authController";
import { getPurpose } from '../../core/api/purposeApi.js';
import { renderPurpose } from "../purpose/purposeRenderer";

export function initProfileController() {
    initAuthController();
    loadPurpose();
}

async function loadPurpose() {
    const profilePurposeText =
                document.getElementById(
                    'purpose-text'
                );
    
            if (!profilePurposeText) {
                console.log(
                    'Место для вставки предназначения не найдено'
                );
    
                return;
            }
    
            try {
    
                const data =
                    await getPurpose();
    
                if (data.success) {
    
                    const html =
                        renderPurpose(data.data);
    
                    profilePurposeText.innerHTML =
                        html;
    
                } else {
    
                    profilePurposeText.innerHTML =
                        `<p class="base-text">${data.error}</p>`;
                }
    
            } catch (error) {
    
                console.error(
                    'Ошибка загрузки профиля:',
                    error
                );
    
                profilePurposeText.innerHTML =
                    `<p class="base-text">
                        Не удалось загрузить данные. Попробуйте позже.
                    </p>`;
            }
}