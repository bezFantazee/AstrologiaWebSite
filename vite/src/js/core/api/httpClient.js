async function request(url, options = {}) {
    const response = await fetch(url, options);
    let data;

    try {
        data = await response.json();
    } catch {
        throw new Error('Сервер вернул некорректный JSON');
    }

    if (!response.ok) {
        const error = new Error(
            data?.error || `Ошибка HTTP: ${response.status}`
        );

        error.status = response.status;
        error.data = data;

        throw error;
    }

    return data;
}

export async function get(url) {
    return request(url, {
        method: 'GET'
    });
}

export async function post(url, body = null) {
    return request(url, {
        method: 'POST',
        body
    });
}