import { savePurpose } from "../../core/api/purposeApi";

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
        window.location.href = '/profile';
    }
}

async function saveAxis(axisId, birthDatetime) {
    try {
        const result = await savePurpose(
            JSON.stringify({
                axis_id: axisId,
                birth_datetime: birthDatetime
            })
        );

        if (result.success) {
            console.log("Сохранено");
            window.location.href = '/profile'; 
        }
    } catch (error) {
        console.error("Ошибка сохранения", error);
    }
}