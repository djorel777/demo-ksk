import { useState } from 'react';
import { Navigate, useNavigate } from 'react-router-dom';
import Button from '../components/Button.jsx';
import Card from '../components/Card.jsx';
import Input from '../components/Input.jsx';
import { useApi } from '../hooks/useApi.js';
import { useAuth } from '../contexts/AuthContext.jsx';
import { useLang } from '../contexts/LangContext.jsx';

function LoginPage() {
  const navigate = useNavigate();
  const { request } = useApi();
  const { login, isAuthenticated } = useAuth();
  const { t } = useLang();

  const [phone, setPhone] = useState('');
  const [password, setPassword] = useState('');
  const [error, setError] = useState('');

  const handleSubmit = async (event) => {
    event.preventDefault();
    setError('');

    try {
      const data = await request('/api/auth/login', {
        method: 'POST',
        body: JSON.stringify({ phone, password })
      });

      login(data.token, data.user);
      navigate('/');
    } catch (err) {
      setError(err.message);
    }
  };

  if (isAuthenticated) {
    return <Navigate to="/" replace />;
  }

  return (
    <section className="auth-wrap">
      <Card className="auth-card reveal-item">
        <h1>{t('login')}</h1>
        <form onSubmit={handleSubmit} className="stack-md">
          <Input label={t('phone')} value={phone} onChange={(e) => setPhone(e.target.value)} required />
          <Input label={t('password')} type="password" value={password} onChange={(e) => setPassword(e.target.value)} required />
          {error && <p className="error-text">{error}</p>}
          <Button type="submit">{t('login')}</Button>
        </form>
      </Card>
    </section>
  );
}

export default LoginPage;
