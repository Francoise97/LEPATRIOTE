import React, { useEffect, useState, useRef } from 'react';

export default function PostArticleAds({ csrfToken }) {
    const [ads, setAds] = useState([]);
    const [loading, setLoading] = useState(true);
    const impressionTrackedRef = useRef(new Set());

    useEffect(() => {
        async function fetchAds() {
            try {
                const response = await fetch('/api/advertisements/post_article');
                if (response.ok) {
                    const data = await response.json();
                    setAds(data.ads || []);
                }
            } catch (error) {
                console.error('Failed to fetch post-article ads:', error);
            } finally {
                setLoading(false);
            }
        }

        fetchAds();
    }, []);

    // Tracking des impressions
    useEffect(() => {
        if (ads.length === 0) return;

        const trackImpressions = async () => {
            for (const ad of ads) {
                if (impressionTrackedRef.current.has(ad.id)) continue;

                try {
                    await fetch(`/api/advertisements/${ad.id}/impression`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                    });
                    impressionTrackedRef.current.add(ad.id);
                } catch (error) {
                    console.error('Failed to track impression:', error);
                }
            }
        };

        const timer = setTimeout(trackImpressions, 1000);
        return () => clearTimeout(timer);
    }, [ads, csrfToken]);

    const handleClick = async (ad) => {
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

    if (loading || ads.length === 0) return null;

    return (
        <div className="post-article-ads">
            <div className="post-article-ads-container">
                {ads.map((ad) => (
                    <div key={ad.id} className="post-article-ad">
                        <span className="post-article-ad-label">Publicité</span>
                        <a
                            href={ad.target_url}
                            target="_blank"
                            rel="noopener noreferrer"
                            onClick={() => handleClick(ad)}
                            className="post-article-ad-link"
                        >
                            <img
                                src={ad.image}
                                alt={ad.title}
                                loading="lazy"
                                decoding="async"
                                className="post-article-ad-image"
                            />
                        </a>
                    </div>
                ))}
            </div>
        </div>
    );
}
