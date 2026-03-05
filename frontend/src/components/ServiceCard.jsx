import Card from './Card.jsx';
import Button from './Button.jsx';

function ServiceCard({ service, onRequest, buttonLabel }) {
  return (
    <Card className="service-card reveal-item">
      <div className="service-header">
        <span className="service-icon">{service.icon_emoji || '🔧'}</span>
        <h3>{service.title}</h3>
      </div>
      <p className="muted">{service.description}</p>
      <div className="service-footer">
        <strong>{Number(service.price).toLocaleString()} ₸</strong>
        <Button type="button" onClick={() => onRequest(service)}>
          {buttonLabel}
        </Button>
      </div>
    </Card>
  );
}

export default ServiceCard;
