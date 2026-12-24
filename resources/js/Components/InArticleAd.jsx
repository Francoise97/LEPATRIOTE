import React, { useEffect, useState, useRef } from 'react';

export default function InArticleAd({ csrfToken, afterParagraph = 3 }) {
    const [ad, setAd] = useState(null);
    const [loading, setLoading] = useState(true);
    const impressionTrackedRef = useRef(false);

    useEffect(() => {
        async function fetchAd() {
            try {
                const response = await fetch('/api/advertisements/in_article');
                if (response.ok) {
                    const data = await response.json();
                    setAd(data.ad || null);
                }
            } catch (error) {
                console.error('Failed to fetch in-article ad:', error);
            } finally {
                setLoading(false);
            }
        }

        fetchAd();
    }, []);

    // Tracking des impressions
    useEffect(() => {
        if (!ad || impressionTrackedRef.current) return;

        const trackImpression = async () => {
            try {
                await fetch(`/api/advertisements/${ad.id}/impression`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                });
                impressionTrackedRef.current = true;
            } catch (error) {
                console.error('Failed to track impression:', error);
            }
        };

        const timer = setTimeout(trackImpression, 1000);
        return () => clearTimeout(timer);
    }, [ad, csrfToken]);

    const handleClick = async () => {
        if (!ad) return;

        try {
            await fetch(`/api/advertisements/${ad.id}/click`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
            });
        } catch (error) {
            console.error('Failed to track click:', error);
        }
    };

    if (loading || !ad) return null;

    return (
        <div className="in-article-ad">
            <div className="in-article-ad-container">
                <span className="in-article-ad-label">Publicité</span>
                <a
                    href={ad.target_url}
                    target="_blank"
                    rel="noopener noreferrer"
                    onClick={handleClick}
                    className="in-article-ad-link"
                >
                    <img
                        src={ad.image}
                        alt={ad.title}
                        loading="lazy"
                        decoding="async"
                        className="in-article-ad-image"
                    />
                </a>
            </div>
        </div>
    );
}
