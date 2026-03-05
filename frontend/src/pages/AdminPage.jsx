import { useEffect, useMemo, useState } from 'react';
import Button from '../components/Button.jsx';
import Card from '../components/Card.jsx';
import Input from '../components/Input.jsx';
import { useApi } from '../hooks/useApi.js';
import { useLang } from '../contexts/LangContext.jsx';

function AdminPage() {
  const { request } = useApi();
  const { t } = useLang();
  const [activeTab, setActiveTab] = useState('requests');
  const [requests, setRequests] = useState([]);
  const [users, setUsers] = useState([]);
  const [search, setSearch] = useState('');
  const [error, setError] = useState('');
  const [contentForm, setContentForm] = useState({
    type: 'news',
    title_ru: '',
    title_kz: '',
    title_en: '',
    content_ru: '',
    content_kz: '',
    content_en: ''
  });
  const [success, setSuccess] = useState('');

  useEffect(() => {
    request('/api/requests')
      .then((data) => setRequests(data.items || []))
      .catch((err) => setError(err.message));
  }, [request]);

  useEffect(() => {
    if (activeTab !== 'users') {
      return;
    }

    const query = search.trim() ? `?search=${encodeURIComponent(search.trim())}` : '';
    request(`/api/admin/users${query}`)
      .then((data) => setUsers(data.items || []))
      .catch((err) => setError(err.message));
  }, [activeTab, request, search]);

  const kanban = useMemo(() => {
    const grouped = {
      new: [],
      in_progress: [],
      completed: []
    };

    requests.forEach((item) => {
      if (item.status === 'completed') {
        grouped.completed.push(item);
      } else if (item.status === 'new') {
        grouped.new.push(item);
      } else {
        grouped.in_progress.push(item);
      }
    });

    return grouped;
  }, [requests]);

  const updateStatus = async (item, status) => {
    try {
      await request(`/api/requests/${item.id}`, {
        method: 'PUT',
        body: JSON.stringify({ status })
      });
      setRequests((prev) =>
        prev.map((row) => (row.id === item.id ? { ...row, status } : row))
      );
    } catch (err) {
      setError(err.message);
    }
  };

  const publishAnnouncement = async (event) => {
    event.preventDefault();
    setError('');
    setSuccess('');

    try {
      await request('/api/admin/announcements', {
        method: 'POST',
        body: JSON.stringify(contentForm)
      });
      setContentForm({
        type: 'news',
        title_ru: '',
        title_kz: '',
        title_en: '',
        content_ru: '',
        content_kz: '',
        content_en: ''
      });
      setSuccess(t('admin_publish_success'));
    } catch (err) {
      setError(err.message);
    }
  };

  return (
    <section className="admin-layout">
      <aside className="admin-sidebar glass">
        <h3>{t('admin')}</h3>
        <button className={`btn btn-ghost ${activeTab === 'requests' ? 'active-tab' : ''}`} type="button" onClick={() => setActiveTab('requests')}>
          {t('admin_requests')}
        </button>
        <button className={`btn btn-ghost ${activeTab === 'users' ? 'active-tab' : ''}`} type="button" onClick={() => setActiveTab('users')}>
          {t('admin_users')}
        </button>
        <button className={`btn btn-ghost ${activeTab === 'content' ? 'active-tab' : ''}`} type="button" onClick={() => setActiveTab('content')}>
          {t('admin_content')}
        </button>
      </aside>

      <div className="admin-main">
        {error && <p className="error-text">{error}</p>}
        {success && <p className="success-text">{success}</p>}

        {activeTab === 'requests' && (
          <Card className="reveal-item">
            <h2>{t('admin_requests')}</h2>
            <div className="kanban-grid">
              <div className="kanban-col">
                <h4>{t('status_new')}</h4>
                {kanban.new.map((item) => (
                  <div className="kanban-item" key={item.id}>
                    <strong>#{item.id}</strong>
                    <p className="muted">{item.resident_name}</p>
                    <p className="muted">{item.comment || '-'}</p>
                    <Button type="button" onClick={() => updateStatus(item, 'in_progress')}>{t('to_progress')}</Button>
                  </div>
                ))}
              </div>
              <div className="kanban-col">
                <h4>{t('status_in_progress')}</h4>
                {kanban.in_progress.map((item) => (
                  <div className="kanban-item" key={item.id}>
                    <strong>#{item.id}</strong>
                    <p className="muted">{item.resident_name}</p>
                    <p className="muted">{item.comment || '-'}</p>
                    <Button type="button" onClick={() => updateStatus(item, 'completed')}>{t('to_completed')}</Button>
                  </div>
                ))}
              </div>
              <div className="kanban-col">
                <h4>{t('status_completed')}</h4>
                {kanban.completed.map((item) => (
                  <div className="kanban-item" key={item.id}>
                    <strong>#{item.id}</strong>
                    <p className="muted">{item.resident_name}</p>
                    <p className="muted">{item.comment || '-'}</p>
                  </div>
                ))}
              </div>
            </div>
          </Card>
        )}

        {activeTab === 'users' && (
          <Card className="reveal-item">
            <h2>{t('admin_users')}</h2>
            <div className="users-toolbar">
              <Input
                label={t('search')}
                value={search}
                onChange={(e) => setSearch(e.target.value)}
                placeholder={t('search_users')}
              />
            </div>
            <div className="users-table-wrap">
              <table className="users-table">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>{t('phone')}</th>
                    <th>{t('full_name')}</th>
                    <th>{t('role')}</th>
                    <th>{t('lang')}</th>
                    <th>{t('apartment')}</th>
                  </tr>
                </thead>
                <tbody>
                  {users.map((user) => (
                    <tr key={user.id}>
                      <td>{user.id}</td>
                      <td>{user.phone}</td>
                      <td>{user.full_name}</td>
                      <td>{user.role}</td>
                      <td>{user.lang}</td>
                      <td>{user.apartment_number ? `${user.block || ''}-${user.apartment_number}` : '-'}</td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </Card>
        )}

        {activeTab === 'content' && (
          <Card className="reveal-item">
            <h2>{t('admin_content')}</h2>
            <form className="stack-md" onSubmit={publishAnnouncement}>
              <label className="input-group">
                <span className="input-label">{t('type')}</span>
                <select
                  className="lang-select"
                  value={contentForm.type}
                  onChange={(e) => setContentForm((prev) => ({ ...prev, type: e.target.value }))}
                >
                  <option value="news">news</option>
                  <option value="marketplace">marketplace</option>
                  <option value="alert">alert</option>
                </select>
              </label>
              <Input
                label={`${t('title')} (RU)`}
                value={contentForm.title_ru}
                onChange={(e) => setContentForm((prev) => ({ ...prev, title_ru: e.target.value }))}
              />
              <Input
                label={`${t('title')} (KZ)`}
                value={contentForm.title_kz}
                onChange={(e) => setContentForm((prev) => ({ ...prev, title_kz: e.target.value }))}
              />
              <Input
                label={`${t('title')} (EN)`}
                value={contentForm.title_en}
                onChange={(e) => setContentForm((prev) => ({ ...prev, title_en: e.target.value }))}
              />
              <label className="input-group">
                <span className="input-label">{t('content')} (RU)</span>
                <textarea
                  className="input textarea"
                  rows="5"
                  value={contentForm.content_ru}
                  onChange={(e) => setContentForm((prev) => ({ ...prev, content_ru: e.target.value }))}
                />
              </label>
              <label className="input-group">
                <span className="input-label">{t('content')} (KZ)</span>
                <textarea
                  className="input textarea"
                  rows="5"
                  value={contentForm.content_kz}
                  onChange={(e) => setContentForm((prev) => ({ ...prev, content_kz: e.target.value }))}
                />
              </label>
              <label className="input-group">
                <span className="input-label">{t('content')} (EN)</span>
                <textarea
                  className="input textarea"
                  rows="5"
                  value={contentForm.content_en}
                  onChange={(e) => setContentForm((prev) => ({ ...prev, content_en: e.target.value }))}
                />
              </label>
              <Button type="submit">{t('publish')}</Button>
            </form>
          </Card>
        )}
      </div>
    </section>
  );
}

export default AdminPage;
