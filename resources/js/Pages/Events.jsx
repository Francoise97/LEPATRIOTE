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

            {events.data.length === 0 ? (
                <div className="events-empty">
                    <p>Aucun événement à venir pour le moment.</p>
                </div>
            ) : (
                <div className="events-grid">
                    {events.data.map(event => (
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

            <style jsx>{`
                .events-page { max-width: 1200px; margin: 0 auto; padding: 40px 20px; }
                .events-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; flex-wrap: wrap; gap: 20px; }
                .events-header h1 { margin: 0; font-size: 2.5rem; color: var(--ink); }
                .events-filters select { padding: 10px 20px; border: 2px solid var(--line); border-radius: 8px; font-size: 16px; cursor: pointer; }
                .events-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 24px; }
                .event-card { background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.08); transition: transform 0.2s ease, box-shadow 0.2s ease; text-decoration: none; color: inherit; }
                .event-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,0.12); }
                .event-card.featured { border: 2px solid var(--green); }
                .event-image { position: relative; height: 200px; overflow: hidden; }
                .event-image img { width: 100%; height: 100%; object-fit: cover; }
                .featured-badge { position: absolute; top: 12px; right: 12px; background: var(--green); color: white; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
                .event-content { display: flex; padding: 20px; gap: 16px; }
                .event-date { display: flex; flex-direction: column; align-items: center; justify-content: center; min-width: 60px; height: 60px; background: var(--green-soft); border-radius: 12px; color: var(--green); }
                .event-date .day { font-size: 24px; font-weight: 700; line-height: 1; }
                .event-date .month { font-size: 12px; text-transform: uppercase; margin-top: 4px; }
                .event-info { flex: 1; }
                .event-info h3 { margin: 0 0 8px 0; font-size: 18px; color: var(--ink); }
                .event-location { margin: 0 0 8px 0; font-size: 14px; color: var(--muted); }
                .event-category { display: inline-block; padding: 4px 12px; background: var(--alt); border-radius: 12px; font-size: 12px; color: var(--muted); }
                .events-empty { text-align: center; padding: 60px 20px; color: var(--muted); }
            `}</style>
        </div>
    );
}
