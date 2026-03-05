import { useEffect, useState } from 'react';
import Card from '../components/Card.jsx';
import { useApi } from '../hooks/useApi.js';
import { useLang } from '../contexts/LangContext.jsx';

function RequestsPage() {
  const { request } = useApi();
  const { t } = useLang();
  const [items, setItems] = useState([]);
  const [error, setError] = useState('');

  useEffect(() => {
    request('/api/requests')
      .then((data) => setItems(data.items || []))
      .catch((err) => setError(err.message));
  }, []);

  return (
    <section className="page-grid">
      <h1>{t('my_requests')}</h1>
      {error && <p className="error-text">{error}</p>}
      <div className="news-grid">
        {items.map((item) => (
          <Card key={item.id} className="reveal-item">
            <h3>#{item.id} - {item.status}</h3>
            <p className="muted">{item.comment || '-'}</p>
          </Card>
        ))}
        {items.length === 0 && !error && (
          <Card className="reveal-item">
            <p className="muted">{t('empty_requests')}</p>
          </Card>
        )}
      </div>
    </section>
  );
}

export default RequestsPage;
