import axios from 'axios';

// Get API base from meta tag (set in app.blade). Fallback to '/api'.
const apiBase = document.querySelector('meta[name="api-base"]')?.getAttribute('content') || '/api';

const apiClient = axios.create({
    baseURL: apiBase,
    withCredentials: true, // send and receive cookies (needed for Sanctum/session)
    headers: {
        'X-Requested-With': 'XMLHttpRequest',
    },
});

export default apiClient;
