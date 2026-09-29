export function renderPurpose(data) {
    let htmlContent = "";

    if (!data || !Array.isArray(data.purpose)) {
        console.error("Invalid data:", data);
        return "<p>Ошибка данных</p>";
    }

    htmlContent += `<strong class="base-title">${data.southSign} / ${data.northSign}</strong><br><br>`;

    data.purpose.forEach(node => {
        if (!node) return;

        htmlContent += `<b class="base-title" style="color: #433626">${node.title ?? ''}</b><br>`;
        htmlContent += `<i class="base-text">${node.description ?? ''}:</i><br><ul class="base-text base-ul">`;

        const traits = Array.isArray(node.traits) ? node.traits : [];

        traits.forEach(trait => {
            htmlContent += `<li class="base-li">${trait}</li>`;
        });

        htmlContent += `</ul><br>`;
        htmlContent += `<i class="base-text">${node.conclusion ?? ''}</i><br><br>`;
    });

    return htmlContent;
}

export function showPurposeError(message, title = "Результат") {
        const modal = document.getElementById('custom-alert');
        const titleEl = document.getElementById('alert-title');
        const textEl = document.getElementById('alert-text');

        if(modal && titleEl && textEl) {
            titleEl.innerText = title; // Заголовок обычно оставляют текстом
            textEl.innerHTML = message; // Теперь здесь будет работать HTML
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
    }