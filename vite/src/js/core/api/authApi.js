import { post } from './httpClient.js';

export async function login(formData) {
    return post('/api/auth', formData);
}

export async function register(formData) {
    return post('/api/register', formData);
}

export async function logout() {
    return post('/api/logout');
}