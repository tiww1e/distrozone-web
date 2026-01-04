import axios from 'axios';
import { API_CONFIG, CSRF_TOKEN_URL } from './config.js';

// Buat instance axios
const api = axios.create(API_CONFIG);

// Interceptor untuk handle CSRF token
api.interceptors.request.use(
    async (config) => {
        // Jika butuh CSRF token untuk non-GET requests
        if (config.method !== 'get') {
            await axios.get(CSRF_TOKEN_URL, { 
                withCredentials: true 
            });
        }
        return config;
    },
    (error) => {
        return Promise.reject(error);
    }
);

// Interceptor untuk handle response
api.interceptors.response.use(
    (response) => response,
    (error) => {
        if (error.response?.status === 401) {
            // Redirect ke login jika unauthorized
            window.location.href = '/login';
        }
        if (error.response?.status === 419) {
            // CSRF token expired, refresh page
            window.location.reload();
        }
        return Promise.reject(error);
    }
);

export default api;