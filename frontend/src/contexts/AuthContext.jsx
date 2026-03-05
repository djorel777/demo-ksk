import { createContext, useContext, useMemo, useState } from 'react';

const AuthContext = createContext(null);

export function AuthProvider({ children }) {
  const [token, setToken] = useState(() => localStorage.getItem('token') || '');
  const [profile, setProfile] = useState(() => {
    const raw = localStorage.getItem('profile');
    return raw ? JSON.parse(raw) : null;
  });

  const login = (nextToken, nextProfile) => {
    setToken(nextToken);
    setProfile(nextProfile);
    localStorage.setItem('token', nextToken);
    localStorage.setItem('profile', JSON.stringify(nextProfile));
  };

  const logout = () => {
    setToken('');
    setProfile(null);
    localStorage.removeItem('token');
    localStorage.removeItem('profile');
  };

  const value = useMemo(
    () => ({
      token,
      profile,
      isAuthenticated: Boolean(token),
      login,
      logout
    }),
    [token, profile]
  );

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}

export function useAuth() {
  const context = useContext(AuthContext);
  if (!context) {
    throw new Error('useAuth must be used within AuthProvider');
  }

  return context;
}