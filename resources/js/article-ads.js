// Injection des publicités dans les articles
import { createRoot } from 'react-dom/client';
import React from 'react';
import InArticleAd from './Components/InArticleAd';
import PostArticleAds from './Components/PostArticleAds';
import TopBannerAd from './Components/TopBannerAd';

// Inject InArticleAd after a specific paragraph
function injectInArticleAd() {
    const articleContent = document.querySelector('.article-content');
    if (!articleContent) return;

    const paragraphs = articleContent.querySelectorAll('p');
    if (paragraphs.length < 3) return;

    // Inject after 3rd paragraph by default
    const targetParagraph = paragraphs[2];
    const adContainer = document.createElement('div');
    adContainer.className = 'in-article-ad-container-mount';
    targetParagraph.after(adContainer);

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const root = createRoot(adContainer);
    root.render(<InArticleAd csrfToken={csrfToken} />);
}

// Inject PostArticleAds after article content
function injectPostArticleAds() {
    const articleContent = document.querySelector('.article-content');
    if (!articleContent) return;

    const adContainer = document.createElement('div');
    adContainer.className = 'post-article-ads-container-mount';
    articleContent.after(adContainer);

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const root = createRoot(adContainer);
    root.render(<PostArticleAds csrfToken={csrfToken} />);
}

// Inject TopBannerAd if on article page
function injectTopBannerAd() {
    const header = document.querySelector('header.head');
    if (!header) return;

    const adContainer = document.createElement('div');
    adContainer.className = 'top-banner-ad-container-mount';
    header.after(adContainer);

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const root = createRoot(adContainer);
    root.render(<TopBannerAd csrfToken={csrfToken} />);
}

// Initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        injectTopBannerAd();
        injectInArticleAd();
        injectPostArticleAds();
    });
} else {
    injectTopBannerAd();
    injectInArticleAd();
    injectPostArticleAds();
}
