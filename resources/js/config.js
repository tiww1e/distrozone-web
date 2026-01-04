// Config untuk API
export const API_CONFIG = {
    baseURL: import.meta.env.VITE_API_URL || 'http://127.0.0.1:8000/api',
    timeout: 30000,
    withCredentials: true, // Penting untuk session/cookie
    headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
    }
};

// Export untuk digunakan di file lain
export const API_BASE_URL = API_CONFIG.baseURL;
export const CSRF_TOKEN_URL = 'http://127.0.0.1:8000/sanctum/csrf-cookie';