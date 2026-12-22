import React from 'react';

export default function Events({ events, categories, filters }) {
    return (
        <div className="events-page">
            <div className="events-header">
                <h1>Événements</h1>
                <div className="events-filters">
                    <select 
                        value={filters.category || ''} 
                        onChange={(e) => window.location.href = `?category=${e.target.value}`}
                    >
                        <option value="">Toutes les catégories</option>
                        {categories.map(cat => (
                            <option key={cat} value={cat}>{cat}</option>
                        ))}
                    </select>
                </div>
            </div>

            {events.length === 0 ? (
                <div className="events-empty">
                    <p>Aucun événement à venir pour le moment.</p>
                </div>
            ) : (
                <div className="events-grid">
                    {events.map(event => (
                        <a 
                            key={event.id} 
                            href={`/evenements/${event.slug}`} 
                            className={`event-card ${event.is_featured ? 'featured' : ''}`}
                        >
                            {event.image && (
                                <div className="event-image">
                                    <img src={`/storage/${event.image}`} alt={event.title} loading="lazy" />
                                    {event.is_featured && <span className="featured-badge">À la une</span>}
                                </div>
                            )}
                            <div className="event-content">
                                <div className="event-date">
                                    <span className="day">{new Date(event.start_date).getDate()}</span>
                                    <span className="month">{new Date(event.start_date).toLocaleString('fr-FR', { month: 'short' })}</span>
                                </div>
                                <div className="event-info">
                                    <h3>{event.title}</h3>
                                    {event.location && <p className="event-location">📍 {event.location}</p>}
                                    {event.category && <span className="event-category">{event.category}</span>}
                                </div>
                            </div>
                        </a>
                    ))}
                </div>
            )}
        </div>
    );
}
