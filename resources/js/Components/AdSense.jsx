import React, { useEffect, useState } from 'react';

export default function AdSense({ position = 'header' }) {
    const [adCode, setAdCode] = useState('');
    const [enabled, setEnabled] = useState(false);

    useEffect(() => {
        async function fetchAdCode() {
            try {
                const response = await fetch('/api/adsense/' + position);
                if (response.ok) {
                    const data = await response.json();
                    setEnabled(data.enabled);
                    setAdCode(data.code || '');
                }
            } catch (error) {
                console.error('Failed to fetch AdSense code:', error);
            }
        }

        fetchAdCode();
    }, [position]);

    if (!enabled || !adCode) return null;

    return (
        <div className={`adsense-container adsense-${position}`}>
            <div dangerouslySetInnerHTML={{ __html: adCode }} />
        </div>
    );
}
