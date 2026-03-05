import { useState } from 'react';
import Button from './Button.jsx';
import Input from './Input.jsx';

function RequestModal({ isOpen, service, onClose, onSubmit, t }) {
  const [comment, setComment] = useState('');

  if (!isOpen || !service) {
    return null;
  }

  const handleSubmit = (event) => {
    event.preventDefault();
    onSubmit({ service_id: service.id, comment });
    setComment('');
    onClose();
  };

  return (
    <div className="modal-backdrop" onClick={onClose}>
      <div className="modal glass" onClick={(e) => e.stopPropagation()}>
        <h3>{t('create_request')}</h3>
        <p className="muted">{service.title}</p>
        <form onSubmit={handleSubmit}>
          <Input
            label={t('comment')}
            value={comment}
            onChange={(e) => setComment(e.target.value)}
            placeholder={t('comment')}
          />
          <div className="modal-actions">
            <Button type="button" className="btn-outline" onClick={onClose}>{t('close')}</Button>
            <Button type="submit">{t('create_request')}</Button>
          </div>
        </form>
      </div>
    </div>
  );
}

export default RequestModal;
