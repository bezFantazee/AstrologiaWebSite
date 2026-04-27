export function renderPurpose(data) {
    let htmlContent = "";

    if (!data || !Array.isArray(data.data)) {
        console.error("Invalid data:", data);
        return "<p>Ошибка данных</p>";
    }

    htmlContent += `<strong class="base-title">${data.southSign} / ${data.northSign}</strong><br><br>`;

    data.data.forEach(node => {
        if (!node) return;

        htmlContent += `<b class="base-title" style="color: #433626">${node.title ?? ''}</b><br>`;
        htmlContent += `<i class="base-text">${node.description ?? ''}:</i><br><ul class="base-text base-ul">`;

        // 🔥 защита здесь
        const traits = Array.isArray(node.traits) ? node.traits : [];

        traits.forEach(trait => {
            htmlContent += `<li class="base-li">${trait}</li>`;
        });

        htmlContent += `</ul><br>`;
        htmlContent += `<i class="base-text">${node.conclusion ?? ''}</i><br><br>`;
    });

    return htmlContent;
}