import { useEffect, useState } from 'react';
import RequestModal from '../components/RequestModal.jsx';
import ServiceCard from '../components/ServiceCard.jsx';
import { useApi } from '../hooks/useApi.js';
import { useLang } from '../contexts/LangContext.jsx';

function ServicesPage() {
  const { request } = useApi();
  const { t } = useLang();

  const [services, setServices] = useState([]);
  const [selectedService, setSelectedService] = useState(null);
  const [isModalOpen, setModalOpen] = useState(false);
  const [error, setError] = useState('');
  const [success, setSuccess] = useState('');

  useEffect(() => {
    request('/api/services')
      .then((data) => setServices(data.items || []))
      .catch((err) => {
        setServices([]);
        setError(err.message);
      });
  }, [request]);

  const openModal = (service) => {
    setSelectedService(service);
    setModalOpen(true);
  };

  const submitRequest = async (payload) => {
    await request('/api/requests', {
      method: 'POST',
      body: JSON.stringify(payload)
    });
    setSuccess(t('request_sent'));
  };

  return (
    <section>
      <h1>{t('services')}</h1>
      {error && <p className="error-text">{error}</p>}
      {success && <p className="success-text">{success}</p>}
      <div className="services-grid">
        {services.map((service) => (
          <ServiceCard key={service.id} service={service} onRequest={openModal} buttonLabel={t('create_request')} />
        ))}
      </div>
      <RequestModal
        isOpen={isModalOpen}
        service={selectedService}
        onClose={() => setModalOpen(false)}
        onSubmit={submitRequest}
        t={t}
      />
    </section>
  );
}

export default ServicesPage;
