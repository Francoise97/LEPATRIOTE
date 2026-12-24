import React, { useEffect, useState } from 'react';

export default function NativeAd({ position = 'sidebar' }) {
    const [ad, setAd] = useState(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        async function fetchAd() {
            try {
                const response = await fetch(`/api/native-ads/${position}`);
                if (response.ok) {
                    const data = await response.json();
                    // Ne définir l'ad que si les données sont valides
                    if (data && data.id && data.title) {
                        setAd(data);
                    }
                }
            } catch (error) {
                console.error('Failed to fetch native ad:', error);
            } finally {
                setLoading(false);
            }
        }

        fetchAd();
    }, [position]);

    // Ne rien afficher si en chargement ou pas de pub
    if (loading || !ad) return null;

    // Fonction pour obtenir l'URL embed des vidéos
    const getVideoEmbedUrl = (url) => {
        if (!url) return null;

        // YouTube
        const youtubeMatch = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]+)/);
        if (youtubeMatch) {
            return `https://www.youtube.com/embed/${youtubeMatch[1]}?rel=0&modestbranding=1`;
        }

        // Vimeo
        const vimeoMatch = url.match(/vimeo\.com\/(\d+)/);
        if (vimeoMatch) {
            return `https://player.vimeo.com/video/${vimeoMatch[1]}`;
        }

        // Lien direct ou déjà embed
        return url;
    };

    return (
        <div className={`native-ad native-ad-${position}`}>
            <div className="native-ad-label">Publicité</div>

            {ad.media_type === 'video' && ad.video_url ? (
                <div className="native-ad-video">
                    <iframe
                        src={getVideoEmbedUrl(ad.video_url)}
                        frameBorder="0"
                        allow="autoplay; encrypted-media"
                        allowFullScreen
                        loading="lazy"
                    />
                </div>
            ) : ad.image ? (
                <div className="native-ad-image">
                    <img src={`/storage/${ad.image}`} alt={ad.title} loading="lazy" />
                </div>
            ) : null}

            <div className="native-ad-content">
                <h3>{ad.title}</h3>
                {ad.content && <p>{ad.content}</p>}
                {ad.sponsor_name && <p className="native-ad-sponsor">Sponsorisé par {ad.sponsor_name}</p>}
                {ad.link && (
                    <a href={`/pub/native-ads/${ad.id}/click`} target="_blank" rel="noopener noreferrer" className="native-ad-cta">
                        En savoir plus →
                    </a>
                )}
            </div>
        </div>
    );
}
