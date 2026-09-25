import { get, post } from './httpClient.js';

export async function getPurposeStatus() {
    return get('/api/purpose/status');
}

export async function getPurpose() {
    return get('/api/purpose/get');
}

export async function calculatePurpose(formData) {
    return post('/api/purpose/calculate', formData);
}

export async function savePurpose(body) {
    return post('/api/purpose/save', body);
}