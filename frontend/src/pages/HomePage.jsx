import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import Card from '../components/Card.jsx';
import { useAuth } from '../contexts/AuthContext.jsx';
import { useLang } from '../contexts/LangContext.jsx';
import { useApi } from '../hooks/useApi.js';

function HomePage() {
  const { profile } = useAuth();
  const { t } = useLang();
  const { request } = useApi();
  const [feedItems, setFeedItems] = useState([]);
  const [error, setError] = useState('');

  useEffect(() => {
    request('/api/feed')
      .then((data) => setFeedItems(data.items || []))
      .catch((err) => setError(err.message));
  }, []);

  return (
    <section className="page-grid">
      <Card className="hero-card reveal-item">
        <h1>{t('welcome')}, {profile?.full_name || 'Resident'}</h1>
        <p className="muted">{t('feed')} + {t('quick_actions')}</p>
        <div className="nav-links">
          <Link className="btn" to="/services">{t('services')}</Link>
          <Link className="btn btn-outline" to="/requests">{t('my_requests')}</Link>
        </div>
      </Card>

      {error && <p className="error-text">{error}</p>}

      <div className="news-grid">
        {feedItems.map((item) => (
          <Card key={item.id} className="news-card reveal-item">
            <h3>{item.title}</h3>
            <p className="muted">{item.content}</p>
          </Card>
        ))}
      </div>
    </section>
  );
}

export default HomePage;
