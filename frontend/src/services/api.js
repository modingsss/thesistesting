import axios from 'axios';

const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api',
  headers: {
    Accept: 'application/json',
  },
});

/**
 * ---------------------------------------------------
 * AUTH TOKEN
 * ---------------------------------------------------
 */
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('token') || localStorage.getItem('member_token');

  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }

  /**
   * 🔥 CRITICAL FIX
   * If request is FormData, DO NOT force JSON headers
   */
  if (config.data instanceof FormData) {
    delete config.headers['Content-Type'];
  } else {
    config.headers['Content-Type'] = 'application/json';
  }

  return config;
});

export default api;

export function storageUrl(path) {
  if (!path) return null;
  const base = (import.meta.env.VITE_API_BASE_URL || import.meta.env.VITE_API_URL || 'http://localhost:8000/api')
    .replace(/\/api\/?$/, '');
  const cleanPath = String(path).replace(/^\/+/, '').replace(/^storage\//, '');
  return `${base}/storage/${cleanPath}`;
}