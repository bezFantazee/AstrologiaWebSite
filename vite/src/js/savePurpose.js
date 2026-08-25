export function handleAxisLogic(data) {
    if (data.need_confirm) {
        console.log("ok");
        openConfirmModal(data.axis_id, data.birth_datetime);
    } else {
        saveAxis(data.axis_id, data.birth_datetime);
    }
}

function openConfirmModal(axisId, birthDatetime) {
    const result = confirm("У вас уже есть сохраненное предназначение. Перезаписать?");
    if (result) {
        saveAxis(axisId, birthDatetime);
    } else {
        window.location.href = '/astrologiaWebSite/index.php?page=profile';
    }
}

async function saveAxis(axisId, birthDatetime) {
    try {
        const response = await fetch('/astrologiaWebSite/api/purpose/save.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ axis_id: axisId, birth_datetime: birthDatetime })
        });

        const result = await response.json();

        if (result.success) {
            console.log("Сохранено");
            window.location.href = '/astrologiaWebSite/index.php?page=profile'; 
        }
    } catch (error) {
        console.error("Ошибка сохранения", error);
    }
}