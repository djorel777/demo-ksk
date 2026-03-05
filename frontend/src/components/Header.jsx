import { Link, useNavigate } from 'react-router-dom';
import { useAuth } from '../contexts/AuthContext.jsx';
import { useLang } from '../contexts/LangContext.jsx';
import { useTheme } from '../contexts/ThemeContext.jsx';
import Button from './Button.jsx';

function Header() {
  const navigate = useNavigate();
  const { profile, logout } = useAuth();
  const { lang, switchLang, t } = useLang();
  const { toggleTheme } = useTheme();

  const onLogout = () => {
    logout();
    navigate('/login');
  };

  return (
    <header className="top-nav glass">
      <div className="container nav-inner">
        <strong className="brand">{t('app_title')}</strong>
        <nav className="nav-links">
          <Link to="/">{t('home')}</Link>
          <Link to="/services">{t('services')}</Link>
          {profile && <Link to="/requests">{t('my_requests')}</Link>}
          {profile?.role === 'admin' && <Link to="/admin">{t('admin')}</Link>}
        </nav>
        <div className="nav-controls">
          <select className="lang-select" value={lang} onChange={(e) => switchLang(e.target.value)}>
            <option value="ru">RU</option>
            <option value="kz">KZ</option>
            <option value="en">EN</option>
          </select>
          <Button type="button" onClick={toggleTheme}>Theme</Button>
          {profile ? (
            <Button type="button" onClick={onLogout}>{t('logout')}</Button>
          ) : (
            <Link className="btn" to="/login">{t('login')}</Link>
          )}
        </div>
      </div>
    </header>
  );
}

export default Header;
