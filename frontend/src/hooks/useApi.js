import { useCallback } from 'react';
import { useAuth } from '../contexts/AuthContext.jsx';
import { useLang } from '../contexts/LangContext.jsx';

export function useApi() {
  const { token } = useAuth();
  const { lang } = useLang();
  const baseUrl = import.meta.env.VITE_API_BASE_URL || '';

  const request = useCallback(async (path, options = {}) => {
    const headers = {
      'Content-Type': 'application/json',
      'Accept-Language': lang,
      ...(options.headers || {})
    };

    if (token) {
      headers.Authorization = `Bearer ${token}`;
    }

    const response = await fetch(`${baseUrl}${path}`, {
      ...options,
      headers
    });

    const payload = await response.json().catch(() => ({}));
    const hasEnvelope = payload && typeof payload === 'object' && Object.prototype.hasOwnProperty.call(payload, 'success');
    const isSuccess = hasEnvelope ? Boolean(payload.success) : response.ok;

    if (!response.ok || !isSuccess) {
      const message = hasEnvelope
        ? payload?.error?.message || 'API request failed'
        : payload?.error || 'API request failed';
      throw new Error(message);
    }

    if (hasEnvelope) {
      return payload.data;
    }

    return payload;
  }, [baseUrl, lang, token]);

  return { request };
}
