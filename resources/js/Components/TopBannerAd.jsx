import React, { useEffect, useState, useRef } from 'react';

export default function TopBannerAd({ csrfToken }) {
    const [ads, setAds] = useState([]);
    const [currentIndex, setCurrentIndex] = useState(0);
    const [loading, setLoading] = useState(true);
    const [paused, setPaused] = useState(false);
    const impressionTrackedRef = useRef(new Set());

    useEffect(() => {
        async function fetchAds() {
            try {
                const response = await fetch('/api/advertisements/top_banner');
                if (response.ok) {
                    const data = await response.json();
                    setAds(data.ads || []);
                }
            } catch (error) {
                console.error('Failed to fetch top banner ads:', error);
            } finally {
                setLoading(false);
            }
        }

        fetchAds();
    }, []);

    const currentAd = ads[currentIndex];
    const rotationInterval = currentAd?.rotation_interval || 5000;

    // Rotation automatique
    useEffect(() => {
        if (ads.length <= 1 || paused) return undefined;

        const timer = setInterval(() => {
            setCurrentIndex((current) => (current + 1) % ads.length);
        }, rotationInterval);

        return () => clearInterval(timer);
    }, [ads.length, rotationInterval, paused]);

    // Tracking des impressions
    useEffect(() => {
        if (!currentAd || impressionTrackedRef.current.has(currentAd.id)) return;

        const trackImpression = async () => {
            try {
                await fetch(`/api/advertisements/${currentAd.id}/impression`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                });
                impressionTrackedRef.current.add(currentAd.id);
            } catch (error) {
                console.error('Failed to track impression:', error);
            }
        };

        const timer = setTimeout(trackImpression, 1000);
        return () => clearTimeout(timer);
    }, [currentAd, csrfToken]);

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
        <div 
            className="top-banner-ad"
            onMouseEnter={() => setPaused(true)}
            onMouseLeave={() => setPaused(false)}
            onFocus={() => setPaused(true)}
            onBlur={() => setPaused(false)}
        >
            <div className="top-banner-ad-container">
                <span className="top-banner-ad-label">Publicité</span>
                <a
                    href={currentAd.target_url}
                    target="_blank"
                    rel="noopener noreferrer"
                    onClick={() => handleClick(currentAd)}
                    className="top-banner-ad-link"
                >
                    <img
                        src={currentAd.image}
                        alt={currentAd.title}
                        loading="lazy"
                        decoding="async"
                        className="top-banner-ad-image"
                    />
                </a>
                {ads.length > 1 && (
                    <div className="top-banner-ad-indicators">
                        {ads.map((_, index) => (
                            <button
                                key={index}
                                className={`top-banner-ad-dot${index === currentIndex ? ' active' : ''}`}
                                onClick={() => setCurrentIndex(index)}
                                aria-label={`Afficher la publicité ${index + 1}`}
                            />
                        ))}
                    </div>
                )}
            </div>
        </div>
    );
}
