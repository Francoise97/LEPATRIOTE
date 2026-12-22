import React from 'react';

export default function EventDetail({ event, relatedEvents }) {
    return (
        <div className="event-detail-page">
            <div className="event-header">
                {event.image && (
                    <div className="event-hero-image">
                        <img src={`/storage/${event.image}`} alt={event.title} />
                    </div>
                )}
                <div className="event-hero-content">
                    {event.category && <span className="event-category-badge">{event.category}</span>}
                    <h1>{event.title}</h1>
                    <div className="event-meta">
                        <div className="meta-item">
                            <span className="meta-icon">📅</span>
                            <span>{new Date(event.start_date).toLocaleDateString('fr-FR', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}</span>
                            {event.end_date && event.end_date !== event.start_date && (
                                <span> - {new Date(event.end_date).toLocaleDateString('fr-FR', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}</span>
                            )}
                        </div>
                        {event.start_time && (
                            <div className="meta-item">
                                <span className="meta-icon">⏰</span>
                                <span>{event.start_time}</span>
                                {event.end_time && <span> - {event.end_time}</span>}
                            </div>
                        )}
                        {event.location && (
                            <div className="meta-item">
                                <span className="meta-icon">📍</span>
                                <span>{event.location}</span>
                            </div>
                        )}
                    </div>
                </div>
            </div>

            <div className="event-body">
                <div className="event-main">
                    {event.description && (
                        <div className="event-description" dangerouslySetInnerHTML={{ __html: event.description }} />
                    )}

                    {(event.organizer || event.contact_email || event.contact_phone || event.website_url) && (
                        <div className="event-contact">
                            <h2>Informations de contact</h2>
                            {event.organizer && <p><strong>Organisateur :</strong> {event.organizer}</p>}
                            {event.contact_email && <p><strong>Email :</strong> <a href={`mailto:${event.contact_email}`}>{event.contact_email}</a></p>}
                            {event.contact_phone && <p><strong>Téléphone :</strong> <a href={`tel:${event.contact_phone}`}>{event.contact_phone}</a></p>}
                            {event.website_url && <p><strong>Site web :</strong> <a href={event.website_url} target="_blank" rel="noopener">{event.website_url}</a></p>}
                        </div>
                    )}
                </div>

                {relatedEvents.length > 0 && (
                    <aside className="event-sidebar">
                        <h3>Événements similaires</h3>
                        <div className="related-events">
                            {relatedEvents.map(relatedEvent => (
                                <a key={relatedEvent.id} href={`/evenements/${relatedEvent.slug}`} className="related-event">
                                    <div className="related-date">
                                        <span className="day">{new Date(relatedEvent.start_date).getDate()}</span>
                                        <span className="month">{new Date(relatedEvent.start_date).toLocaleString('fr-FR', { month: 'short' })}</span>
                                    </div>
                                    <div className="related-info">
                                        <h4>{relatedEvent.title}</h4>
                                        {relatedEvent.location && <p>📍 {relatedEvent.location}</p>}
                                    </div>
                                </a>
                            ))}
                        </div>
                    </aside>
                )}
            </div>

            <style jsx>{`
                .event-detail-page { max-width: 1200px; margin: 0 auto; padding: 40px 20px; }
                .event-header { margin-bottom: 40px; }
                .event-hero-image { width: 100%; height: 400px; overflow: hidden; border-radius: 16px; margin-bottom: 24px; }
                .event-hero-image img { width: 100%; height: 100%; object-fit: cover; }
                .event-hero-content { padding: 0 20px; }
                .event-category-badge { display: inline-block; padding: 8px 16px; background: var(--green); color: white; border-radius: 20px; font-size: 14px; font-weight: 600; margin-bottom: 16px; }
                .event-hero-content h1 { margin: 0 0 20px 0; font-size: 2.5rem; color: var(--ink); }
                .event-meta { display: flex; flex-wrap: wrap; gap: 24px; }
                .meta-item { display: flex; align-items: center; gap: 8px; font-size: 16px; color: var(--muted); }
                .meta-icon { font-size: 20px; }
                .event-body { display: grid; grid-template-columns: 1fr 350px; gap: 40px; }
                .event-main { min-width: 0; }
                .event-description { font-size: 18px; line-height: 1.8; color: var(--text); margin-bottom: 40px; }
                .event-contact { background: var(--alt); padding: 32px; border-radius: 16px; }
                .event-contact h2 { margin: 0 0 20px 0; font-size: 20px; color: var(--ink); }
                .event-contact p { margin: 12px 0; color: var(--text); }
                .event-contact a { color: var(--green); text-decoration: none; }
                .event-contact a:hover { text-decoration: underline; }
                .event-sidebar { padding: 0 20px; }
                .event-sidebar h3 { margin: 0 0 20px 0; font-size: 20px; color: var(--ink); }
                .related-events { display: flex; flex-direction: column; gap: 16px; }
                .related-event { display: flex; gap: 16px; padding: 16px; background: white; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); text-decoration: none; color: inherit; transition: box-shadow 0.2s ease; }
                .related-event:hover { box-shadow: 0 4px 16px rgba(0,0,0,0.1); }
                .related-date { display: flex; flex-direction: column; align-items: center; justify-content: center; min-width: 50px; height: 50px; background: var(--green-soft); border-radius: 10px; color: var(--green); }
                .related-date .day { font-size: 20px; font-weight: 700; line-height: 1; }
                .related-date .month { font-size: 10px; text-transform: uppercase; margin-top: 4px; }
                .related-info h4 { margin: 0 0 4px 0; font-size: 16px; color: var(--ink); }
                .related-info p { margin: 0; font-size: 14px; color: var(--muted); }
                @media (max-width: 900px) { .event-body { grid-template-columns: 1fr; } .event-sidebar { padding: 0; } }
                @media (max-width: 768px) { .event-hero-image { height: 250px; } .event-hero-content h1 { font-size: 1.8rem; } .event-meta { flex-direction: column; gap: 12px; } }
            `}</style>
        </div>
    );
}
