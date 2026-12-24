import React, { useEffect, useRef, useState } from 'react';
import { Head, Link } from '@inertiajs/react';
import NativeAd from '../Components/NativeAd';
import AdSense from '../Components/AdSense';
// import SlideCarousel from '../Components/SlideCarousel'; // Temporarily disabled

function SearchIcon() {
    return (
        <svg aria-hidden="true" viewBox="0 0 24 24">
            <circle cx="10.8" cy="10.8" r="6.8" />
            <path d="m16 16 5 5" />
        </svg>
    );
}

function EyeIcon() {
    return (
        <svg aria-hidden="true" viewBox="0 0 24 24">
            <path d="M2 12s3.6-6 10-6 10 6 10 6-3.6 6-10 6S2 12 2 12Z" />
            <circle cx="12" cy="12" r="2.5" />
        </svg>
    );
}

function HeartIcon() {
    return (
        <svg aria-hidden="true" viewBox="0 0 24 24">
            <path d="M20.8 8.7c0 4.2-8.8 10-8.8 10s-8.8-5.8-8.8-10A4.7 4.7 0 0 1 12 6.1a4.7 4.7 0 0 1 8.8 2.6Z" />
        </svg>
    );
}

function CloseIcon() {
    return (
        <svg aria-hidden="true" viewBox="0 0 24 24">
            <path d="m6 6 12 12M18 6 6 18" />
        </svg>
    );
}

const SIDE_GRADIENTS = [
    'linear-gradient(135deg,#c8202f,#3b0a10)',
    'linear-gradient(135deg,#5d6b63,#1c241f)',
    'linear-gradient(135deg,#0a7a3f,#10311f)',
    'linear-gradient(135deg,#8a6d3b,#2f2412)',
    'linear-gradient(135deg,#3b5b7a,#16202b)',
];

function sideGradient(index) {
    return SIDE_GRADIENTS[index % SIDE_GRADIENTS.length];
}

function formatDate(iso) {
    return new Intl.DateTimeFormat('fr-FR', { day: 'numeric', month: 'short' }).format(new Date(iso));
}

function LikeButton({ article, csrfToken }) {
    const [liked, setLiked] = useState(article.liked);
    const [likes, setLikes] = useState(article.likes);
    const [busy, setBusy] = useState(false);
    const [error, setError] = useState('');

    async function toggleLike() {
        if (busy) return;
        setBusy(true);
        setError('');

        try {
            const response = await fetch(article.likeUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });
            if (!response.ok) throw new Error('Impossible d’enregistrer votre réaction.');
            const result = await response.json();
            setLiked(result.liked);
            setLikes(result.likes);
        } catch {
            setError('Votre réaction n’a pas pu être enregistrée. Réessayez.');
        } finally {
            setBusy(false);
        }
    }

    return (
        <span className="like-control">
            <button type="button" className={`lk${liked ? ' on' : ''}`} onClick={toggleLike} disabled={busy} aria-pressed={liked} aria-label={`${liked ? 'Retirer votre mention J’aime' : 'Aimer cet article'} — ${likes} mention${likes === 1 ? '' : 's'} J’aime`}>
                <HeartIcon /><b>{new Intl.NumberFormat('fr-FR').format(likes)}</b>
            </button>
            {error && <span className="like-error" role="status">{error}</span>}
        </span>
    );
}

function ArticleCard({ article, csrfToken }) {
    return (
        <article className="card">
            <a className={`img${article.image ? '' : ' img--empty'}`} href={article.url} aria-label={`Lire : ${article.title}`}>
                {article.image
                    ? <img src={article.image} alt="" loading="lazy" decoding="async" />
                    : article.video
                        ? <span className="video-tag"><span className="mi" aria-hidden="true">play_arrow</span> Vidéo</span>
                        : null}
            </a>
            <div className="card-body">
                {article.categoryUrl ? (
                    <a className="k" href={article.categoryUrl}>{article.category}</a>
                ) : (
                    <span className="k">{article.category}</span>
                )}
                {article.type === 'opinion' && <span className="opinion-badge">Pointe de vue</span>}
                <h3><a href={article.url}>{article.title}</a></h3>
                <p>{article.excerpt}</p>
                <div className="st">
                    <span className="vw"><EyeIcon /> {new Intl.NumberFormat('fr-FR').format(article.views)} vues</span>
                    <LikeButton article={article} csrfToken={csrfToken} />
                </div>
                <div className="meta">{formatDate(article.publishedAt)}</div>
            </div>
        </article>
    );
}

function SideStory({ article, index }) {
    const image = article?.image || article?.images?.[0];
    if (!article) return null;
    return (
        <a className="side" href={article.url}>
            {image
                ? <img className="side-img" src={image} alt="" loading="lazy" decoding="async" />
                : <span className="side-bg" style={{ background: sideGradient(index) }} />}
            <span className="side-shade" />
            <div className="txt">
                <span className="tag">{article.category}</span>
                {article.type === 'opinion' && <span className="opinion-badge">Pointe de vue</span>}
                <h3>{article.title}</h3>
            </div>
            <span className="side-mark">Le Patriote</span>
        </a>
    );
}

function PronosticCard({ pronostic }) {
    const matchDate = new Date(pronostic.matchAt);
    const dayLabel = new Intl.DateTimeFormat('fr-FR', { weekday: 'short', day: 'numeric', month: 'short' }).format(matchDate);
    const timeLabel = new Intl.DateTimeFormat('fr-FR', { hour: '2-digit', minute: '2-digit' }).format(matchDate).replace(':', ' h ');

    return (
        <div className="pm">
            <div className="pt">
                <span>{pronostic.homeTeam}</span>
                <small>{dayLabel}<br />{timeLabel}</small>
                <span>{pronostic.awayTeam}</span>
            </div>
            <div className="pb">
                <i className="a" style={{ '--w': `${pronostic.homePct}%` }} />
                <i className="d" style={{ '--w': `${pronostic.drawPct}%` }} />
                <i className="b" style={{ '--w': `${pronostic.awayPct}%` }} />
            </div>
            <div className="pl">
                <span>{pronostic.homePct} %</span>
                <span>Nul {pronostic.drawPct} %</span>
                <span>{pronostic.awayPct} %</span>
            </div>
            {(pronostic.homeForm.length > 0 || pronostic.awayForm.length > 0) && (
                <div className="pf">
                    Forme
                    {pronostic.homeForm.map((result, index) => <i key={`h-${index}`} className={result === 'win' ? '' : result === 'draw' ? 'n' : 'l'} />)}
                    {' / '}
                    {pronostic.awayForm.map((result, index) => <i key={`a-${index}`} className={result === 'win' ? '' : result === 'draw' ? 'n' : 'l'} />)}
                </div>
            )}
            {pronostic.analysisUrl && (
                <a className="btn out" href={pronostic.analysisUrl} target="_blank" rel="noopener noreferrer">Voir l’analyse</a>
            )}
        </div>
    );
}

function OfferCard({ offer, filter }) {
    if (filter !== 'all' && offer.group !== filter) return null;

    return (
        <article className="of" data-t={offer.group}>
            <div className="oh">
                <span className={`ty${offer.group === 'bourse' ? ' b' : offer.group === 'appel' ? ' a' : ''}`}>{offer.typeLabel}</span>
                {offer.isNew && <span className="nw">Nouveau</span>}
            </div>
            <h3>{offer.title}</h3>
            <p className="org">{offer.company}{offer.location ? ` · ${offer.location}` : ''}</p>
            <div className="dl">
                <span>{offer.contract || offer.typeLabel}</span>
                <span>{offer.deadline ? `Avant le ${offer.deadline}` : 'Candidature ouverte'}</span>
            </div>
            <a className="btn out" href={offer.url}>Voir l’offre</a>
        </article>
    );
}

export default function Welcome({
    heroArticles = [],
    relatedArticles = [],
    latestArticles = [],
    categorySections = [],
    jobOffers = [],
    pronostics = [],
    pronosticStats = null,
    liveScores = [],
    breakingItems = [],
    breakingLabel = 'FLASH INFO',
    categories = [],
    countries = [],
    selectedCountry = null,
    selectedCategory = null,
    advertisements = [],
    search = '',
    seo = {},
    analytics = {},
    adsense = {},
    locale = 'fr',
    ui = {},
    csrfToken,
    homeUrl,
    newsletterUrl,
    adminUrl,
    currentDate,
    siteAppearance = {},
    footerLinks = [],
    socialLinks = [],
    contactInfo = {},
    allCategories = [],
    // slides = [], // Temporarily disabled
}) {
    const [activeSlide, setActiveSlide] = useState(0);
    const [activeAdSlide, setActiveAdSlide] = useState(0);
    const [adOpen, setAdOpen] = useState(advertisements.length > 0);
    const [canCloseAd, setCanCloseAd] = useState(false);
    const [pauseAdSlides, setPauseAdSlides] = useState(false);
    const [popularTab, setPopularTab] = useState(0);
    const [offerFilter, setOfferFilter] = useState('all');
    const [menuOpen, setMenuOpen] = useState(false);
    const [theme, setTheme] = useState(() => {
        try {
            return document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
        } catch {
            return 'light';
        }
    });
    const toggleTheme = () => {
        const next = theme === 'dark' ? 'light' : 'dark';
        setTheme(next);
        if (next === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
        } else {
            document.documentElement.removeAttribute('data-theme');
        }
        try { localStorage.setItem('lp-theme', next); } catch { /* stockage indisponible */ }
    };
    const [scrollProgress, setScrollProgress] = useState(0);
    const [showTop, setShowTop] = useState(false);
    const adDialogRef = useRef(null);
    const rootRef = useRef(null);
    const adCloseButtonRef = useRef(null);
    const ad = advertisements[activeAdSlide];
    const heroSlides = heroArticles.flatMap((article) => {
        const imageSlides = (article.images || []).map((image, index) => ({
            ...article,
            slideId: `${article.id}-image-${index}`,
            slideImage: image,
            slideVideo: null,
        }));
        const videoSlides = (article.videos || []).map((video, index) => ({
            ...article,
            slideId: `${article.id}-video-${index}`,
            slideImage: null,
            slideVideo: video,
        }));
        const slides = [...imageSlides, ...videoSlides];

        return slides.length > 0
            ? slides
            : [{ ...article, slideId: `${article.id}-article`, slideImage: null, slideVideo: null }];
    });
    const hero = heroSlides[activeSlide];
    const sideArticles = [heroArticles[1], heroArticles[2]]
        .filter(Boolean)
        .concat(
            relatedArticles.filter((a) => !heroArticles.slice(0, 3).some((h) => h.id === a.id)),
            latestArticles.filter((a) => !heroArticles.slice(0, 3).some((h) => h.id === a.id))
        )
        .slice(0, 2);

    useEffect(() => {
        if (heroSlides.length < 2) return undefined;
        const timer = window.setInterval(() => {
            setActiveSlide((current) => (current + 1) % heroSlides.length);
        }, 7000);
        return () => window.clearInterval(timer);
    }, [heroSlides.length]);

    const changeSlide = (direction) => {
        setActiveSlide((current) => (current + direction + heroSlides.length) % heroSlides.length);
    };

    useEffect(() => {
        if (!adOpen || advertisements.length === 0) return undefined;

        const keyHandler = (event) => {
            if (event.key === 'Escape' && canCloseAd) setAdOpen(false);
        };
        document.addEventListener('keydown', keyHandler);
        const previousOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
        adDialogRef.current?.focus();

        return () => {
            document.removeEventListener('keydown', keyHandler);
            document.body.style.overflow = previousOverflow;
        };
    }, [adOpen, advertisements.length, canCloseAd]);

    useEffect(() => {
        if (!adOpen || advertisements.length === 0) return undefined;

        const timer = window.setTimeout(() => setCanCloseAd(true), 5000);
        return () => window.clearTimeout(timer);
    }, [adOpen, advertisements.length]);

    useEffect(() => {
        if (canCloseAd) adCloseButtonRef.current?.focus();
    }, [canCloseAd]);

    useEffect(() => {
        if (!adOpen || pauseAdSlides || advertisements.length < 2) return undefined;

        const timer = window.setInterval(() => {
            setActiveAdSlide((current) => (current + 1) % advertisements.length);
        }, 6000);
        return () => window.clearInterval(timer);
    }, [adOpen, advertisements.length, pauseAdSlides]);

    const changeAdSlide = (direction) => {
        setActiveAdSlide((current) => (current + direction + advertisements.length) % advertisements.length);
    };

    const popularList = relatedArticles.length > 0 ? relatedArticles : latestArticles;
    const recentList = latestArticles.filter((a) => !popularList.some((p) => p.id === a.id)).concat(popularList).slice(0, 5);
    const offerGroups = [...new Set(jobOffers.map((offer) => offer.group))];

    useEffect(() => {
        const onScroll = () => {
            const doc = document.documentElement;
            const max = doc.scrollHeight - doc.clientHeight;
            setScrollProgress(max > 0 ? (doc.scrollTop / max) * 100 : 0);
            setShowTop(doc.scrollTop > 300);
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
        return () => window.removeEventListener('scroll', onScroll);
    }, []);

    useEffect(() => {
        const root = rootRef.current;
        if (!root) return undefined;
        if (!('IntersectionObserver' in window)) {
            root.querySelectorAll('.rev').forEach((element) => element.classList.add('in'));
            return undefined;
        }
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08 });
        root.querySelectorAll('.rev').forEach((element) => observer.observe(element));
        return () => observer.disconnect();
    }, []);

    const [cookieConsent, setCookieConsent] = useState(() => {
        try { return JSON.parse(localStorage.getItem('lp_cookie_consent') || '{}').choice || null; } catch { return null; }
    });
    const [cookieBannerOpen, setCookieBannerOpen] = useState(cookieConsent === null);
    const analyticsLoadedRef = React.useRef(false);

    useEffect(() => {
        if (cookieConsent !== 'accepted' || analyticsLoadedRef.current) return;
        analyticsLoadedRef.current = true;
        if (analytics.ga_id) {
            const s = document.createElement('script');
            s.async = true;
            s.src = `https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(analytics.ga_id)}`;
            document.head.appendChild(s);
            window.dataLayer = window.dataLayer || [];
            window.gtag = window.gtag || function () { window.dataLayer.push(arguments); };
            window.gtag('js', new Date());
            window.gtag('config', analytics.ga_id);
        }
        if (analytics.matomo_url && analytics.matomo_id) {
            window._paq = window._paq || [];
            window._paq.push(['trackPageView']);
            window._paq.push(['enableLinkTracking']);
            const u = `${analytics.matomo_url.replace(/\/$/, '')}/`;
            window._paq.push(['setTrackerUrl', u + 'matomo.php']);
            window._paq.push(['setSiteId', analytics.matomo_id]);
            const d = document, g = d.createElement('script'), s = d.getElementsByTagName('script')[0];
            g.async = true; g.src = u + 'matomo.js'; s.parentNode.insertBefore(g, s);
        }
    }, [cookieConsent, analytics]);

    useEffect(() => {
        const onSettings = () => setCookieBannerOpen(true);
        document.addEventListener('lp:cookie-settings', onSettings);
        return () => document.removeEventListener('lp:cookie-settings', onSettings);
    }, []);

    const chooseCookieConsent = (choice) => {
        try { localStorage.setItem('lp_cookie_consent', JSON.stringify({ choice, ts: Date.now() })); } catch {}
        setCookieConsent(choice);
        setCookieBannerOpen(false);
        document.dispatchEvent(new CustomEvent('lp:consent', { detail: choice }));
    };

    useEffect(() => {
        if (!adminUrl) return undefined;
        const onKey = (event) => {
            if (!(event.ctrlKey && event.altKey && event.key.toLowerCase() === 'a')) return;
            const target = event.target;
            if (target && /^(INPUT|TEXTAREA|SELECT)$/.test(target.tagName)) return;
            event.preventDefault();
            window.location.href = adminUrl;
        };
        document.addEventListener('keydown', onKey);
        return () => document.removeEventListener('keydown', onKey);
    }, [adminUrl]);

    return (
        <>
            <Head title={seo.name ? `Accueil — ${seo.name}` : 'Accueil'}>
                {seo.description && <meta name="description" content={seo.description} />}
                {seo.url && <link rel="canonical" href={seo.url} />}
                {seo.name && <meta property="og:site_name" content={seo.name} />}
                {seo.name && <meta property="og:title" content={`Accueil — ${seo.name}`} />}
                {seo.description && <meta property="og:description" content={seo.description} />}
                {seo.url && <meta property="og:url" content={seo.url} />}
                {seo.url && <meta property="og:type" content="website" />}
                {seo.image && <meta property="og:image" content={seo.image} />}
                {seo.image && <meta name="twitter:card" content="summary_large_image" />}
                {seo.name && <meta name="twitter:title" content={`Accueil — ${seo.name}`} />}
                {seo.description && <meta name="twitter:description" content={seo.description} />}
                {seo.image && <meta name="twitter:image" content={seo.image} />}
                {seo.url && seo.name && (
                    <script type="application/ld+json">{JSON.stringify({
                        '@context': 'https://schema.org',
                        '@graph': [
                            {
                                '@type': 'Organization',
                                name: seo.name,
                                url: seo.url,
                                logo: seo.image || '/images/logo.png',
                                sameAs: socialLinks.length > 0
                                    ? socialLinks
                                    : footerLinks.map(l => l.url).filter(u => /^https?:\/\//.test(u)),
                            },
                            {
                                '@type': 'WebSite',
                                name: seo.name,
                                url: seo.url,
                                inLanguage: 'fr',
                                publisher: { '@type': 'Organization', name: seo.name },
                            },
                        ],
                    })}</script>
                )}
                {adsense.enabled && adsense.globalCode && (
                    <script dangerouslySetInnerHTML={{ __html: adsense.globalCode }} />
                )}
                {adsense.enabled && adsense.metaTag && (
                    <meta name="google-adsense-account" content={adsense.metaTag.match(/content="([^"]+)"/)?.[1] || ''} />
                )}
            </Head>

            <div className="news-site" ref={rootRef} style={{ '--green': siteAppearance.primaryColor || '#0a7a3f', '--red': siteAppearance.accentColor || '#c8202f' }}>
                <div id="bar" style={{ width: `${scrollProgress}%` }} />
                {adOpen && ad && (
                    <div className="ad-modal-backdrop">
                        <section
                            className="ad-modal"
                            role="dialog"
                            aria-modal="true"
                            aria-labelledby="ad-modal-title"
                            aria-describedby="ad-modal-description"
                            ref={adDialogRef}
                            tabIndex="-1"
                            onMouseEnter={() => setPauseAdSlides(true)}
                            onMouseLeave={() => setPauseAdSlides(false)}
                            onFocusCapture={() => setPauseAdSlides(true)}
                            onBlurCapture={(event) => {
                                if (!event.currentTarget.contains(event.relatedTarget)) setPauseAdSlides(false);
                            }}
                            onKeyDown={(event) => {
                                if (event.key !== 'Tab') return;

                                const focusable = [...event.currentTarget.querySelectorAll('a[href], button:not([disabled])')]
                                    .filter((element) => element.getClientRects().length > 0);
                                const first = focusable[0];
                                const last = focusable[focusable.length - 1];

                                if (event.shiftKey && document.activeElement === first) {
                                    event.preventDefault();
                                    last?.focus();
                                } else if (!event.shiftKey && document.activeElement === last) {
                                    event.preventDefault();
                                    first?.focus();
                                }
                            }}
                        >
                            <div className="ad-modal-topline">
                                <span className="ad-modal-badge">Publicité</span>
                                {canCloseAd ? (
                                    <button ref={adCloseButtonRef} className="ad-modal-close" type="button" onClick={() => setAdOpen(false)} aria-label="Fermer la publicité">
                                        <CloseIcon />
                                    </button>
                                ) : (
                                    <span className="ad-modal-countdown" aria-live="polite">Vous pourrez fermer dans quelques secondes</span>
                                )}
                            </div>
                            <a className="ad-modal-link" key={`${ad.url}-${activeAdSlide}`} href={ad.url} target="_blank" rel="noopener noreferrer" aria-label={`Découvrir : ${ad.title}`}>
                                <img className="ad-modal-image" src={ad.image} alt="" loading="lazy" decoding="async" />
                            </a>
                            <div className="ad-modal-footer">
                                <div>
                                    <h2 id="ad-modal-title">{ad.title}</h2>
                                    <p id="ad-modal-description">Découvrez cette offre proposée aux lecteurs du Patriote.</p>
                                </div>
                                {advertisements.length > 1 && (
                                    <div className="ad-modal-controls" aria-label="Navigation des publicités">
                                        <button type="button" onClick={() => changeAdSlide(-1)} aria-label="Publicité précédente"><span className="mi" aria-hidden="true">chevron_left</span></button>
                                        <span aria-live="polite">{activeAdSlide + 1} / {advertisements.length}</span>
                                        <button type="button" onClick={() => changeAdSlide(1)} aria-label="Publicité suivante"><span className="mi" aria-hidden="true">chevron_right</span></button>
                                    </div>
                                )}
                            </div>
                            {!canCloseAd && <span className="ad-modal-progress" aria-hidden="true" />}
                        </section>
                    </div>
                )}

                <div className="top">
                    <div className="w top-inner">
                        <span>{currentDate}</span>
                        <span className="top-links">
                            <a className="hide-sm" href="#newsletter">{ui['nav.newsletter'] || 'Newsletter'}</a>
                            <a className="hide-sm" href="/emplois">{ui['nav.jobs'] || 'Emplois & Stages'}</a>
                            <button type="button" className="theme-toggle" aria-label={theme === 'dark' ? 'Passer en mode clair' : 'Passer en mode sombre'} onClick={toggleTheme}><span className="mi" aria-hidden="true">{theme === 'dark' ? 'light_mode' : 'dark_mode'}</span></button>
                            <span className="lang-switch" aria-label="Langue / Language">
                                <a href={`${homeUrl}?lang=fr`} className={locale === 'fr' ? 'on' : ''} aria-current={locale === 'fr' ? 'true' : undefined}>FR</a>
                                <a href={`${homeUrl}?lang=en`} className={locale === 'en' ? 'on' : ''} aria-current={locale === 'en' ? 'true' : undefined}>EN</a>
                            </span>
                        </span>
                    </div>
                </div>

                <a className="skip-link" href="#contenu">{ui['common.skip_to_content'] || 'Aller au contenu'}</a>
                <header className="head">
                    <div className="w head-inner">
                        <Link className="brand" href={homeUrl} aria-label="Le Patriote, accueil">
                            <img className="lg" src={siteAppearance.logo || '/images/logo.png'} alt="" loading="eager" decoding="async" />
                            <span className="brand-text">LE <b>PATRIOTE</b></span>
                        </Link>
                        <p className={`slo${siteAppearance.font === 'sans' ? ' slo--sans' : ''}`}>{siteAppearance.slogan || 'L’information qui engage'}</p>
                        <form className="search" method="get" action={homeUrl} role="search">
                            <label className="sr-only" htmlFor="site-search">Rechercher une actualité</label>
                            <input id="site-search" name="q" type="search" defaultValue={search} placeholder={ui['common.search_placeholder'] || 'Rechercher une actualité...'} />
                            <label className="sr-only" htmlFor="country-filter">Filtrer par pays</label>
                            <select id="country-filter" name="country" defaultValue={selectedCountry || ''} aria-label="Filtrer par pays">
                                <option value="">Tous les pays</option>
                                {countries.map((country) => <option key={country.id} value={country.id}>{country.name}</option>)}
                            </select>
                            <select id="category-filter" name="category" defaultValue={selectedCategory || ''} aria-label="Filtrer par rubrique">
                                <option value="">Toutes les rubriques</option>
                                {categories.map((category) => <option key={category.id} value={category.id}>{category.name}</option>)}
                            </select>
                            <button type="submit" aria-label={ui['common.search'] || 'Rechercher'}><SearchIcon /></button>
                        </form>
                    </div>
                </header>

                <nav aria-label="Navigation principale">
                    <div className="w">
                        <button type="button" className="burger" aria-label={ui['common.menu'] || 'Menu'} aria-expanded={menuOpen} onClick={() => setMenuOpen((open) => !open)}><span className="mi" aria-hidden="true">menu</span></button>
                        <ul className={menuOpen ? 'open' : ''}>
                            <li className="on"><Link href={homeUrl}>{ui['nav.home'] || 'Accueil'}</Link></li>
                            {categories.slice(0, 5).map((category) => (
                                <li key={category.id} className={category.children?.length ? 'has-dd' : ''}>
                                    <a href={category.url}>{category.name}</a>
                                    {category.children?.length > 0 && (
                                        <>
                                            <div className="dd">
                                                {category.children.map((child) => (
                                                    <a key={child.id} href={child.url}>{child.name}</a>
                                                ))}
                                            </div>
                                            <button
                                                type="button"
                                                className="dd-caret"
                                                aria-label={`Sous-rubriques de ${category.name}`}
                                                aria-expanded="false"
                                                onClick={(event) => {
                                                    event.preventDefault();
                                                    const item = event.currentTarget.closest('li');
                                                    const open = item.classList.toggle('open');
                                                    event.currentTarget.setAttribute('aria-expanded', open);
                                                }}
                                            ><span className="mi" aria-hidden="true">expand_more</span></button>
                                        </>
                                    )}
                                </li>
                            ))}
                            {categories.length > 5 && (
                                <li className="has-dd">
                                    <a href="/rubriques">Autres</a>
                                    <div className="dd">
                                        {categories.slice(5).map((category) => (
                                            <React.Fragment key={category.id}>
                                                <a href={category.url}>{category.name}</a>
                                                {category.children?.map((child) => (
                                                    <a key={child.id} href={child.url} style={{ paddingLeft: 22 }}>— {child.name}</a>
                                                ))}
                                            </React.Fragment>
                                        ))}
                                        <a href="/rubriques" style={{ fontWeight: 700, borderTop: '1px solid rgba(255,255,255,.15)', marginTop: 4, paddingTop: 8 }}>Toutes les rubriques →</a>
                                    </div>
                                    <button
                                        type="button"
                                        className="dd-caret"
                                        aria-label="Autres rubriques"
                                        aria-expanded="false"
                                        onClick={(event) => {
                                            event.preventDefault();
                                            const item = event.currentTarget.closest('li');
                                            const open = item.classList.toggle('open');
                                            event.currentTarget.setAttribute('aria-expanded', open);
                                        }}
                                    ><span className="mi" aria-hidden="true">expand_more</span></button>
                                </li>
                            )}
                            <li><a href="/scores">Scores</a></li>
                            <li><a href="/emplois">{ui['nav.jobs'] || 'Emplois & Stages'}</a></li>
                        </ul>
                    </div>
                </nav>

                {breakingItems.length > 0 && (
                    <section className="flash" aria-label={breakingLabel}>
                        <div className="w flash-inner">
                            <strong>{breakingLabel}</strong>
                            <div className="clip">
                                <div className="run">
                                    {breakingItems.map((item, index) => (
                                        <React.Fragment key={item.id}>
                                            {item.url ? <a href={item.url}>{item.text}</a> : <span>{item.text}</span>}
                                            {index < breakingItems.length - 1 && <span className="sep">·</span>}
                                        </React.Fragment>
                                    ))}
                                    {breakingItems.map((item, index) => (
                                        <React.Fragment key={`dup-${item.id}`}>
                                            {item.url ? <a href={item.url} tabIndex={-1} aria-hidden="true">{item.text}</a> : <span tabIndex={-1} aria-hidden="true">{item.text}</span>}
                                            {index < breakingItems.length - 1 && <span className="sep" aria-hidden="true">·</span>}
                                        </React.Fragment>
                                    ))}
                                </div>
                            </div>
                        </div>
                    </section>
                )}

                {/* Slides temporarily disabled */}
                {/* {slides && slides.length > 0 && (
                    <div className="w" style={{ paddingTop: '24px' }}>
                        <SlideCarousel slides={slides} />
                    </div>
                )} */}

                <div className="w hero">
                    {hero ? (
                        <article className="big" key={hero.slideId}>
                            {hero.slideVideo?.external ? (
                                hero.slideVideo.embedUrl ? (
                                    <iframe
                                        className="bg-media"
                                        src={hero.slideVideo.embedUrl}
                                        title={`Vidéo : ${hero.title}`}
                                        allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        referrerPolicy="strict-origin-when-cross-origin"
                                        allowFullScreen
                                    />
                                ) : null
                            ) : hero.slideVideo ? (
                                <video className="bg-media" controls preload="metadata" playsInline>
                                    <source src={hero.slideVideo.url} />
                                </video>
                            ) : hero.slideImage ? (
                                <img className="bg-media" src={hero.slideImage} alt="" loading="eager" decoding="async" />
                            ) : (
                                <span className="bg-media bg-fallback" style={{ background: 'linear-gradient(135deg,#0a7a3f,#0f2a1c 70%)' }} />
                            )}
                            <span className="big-shade" />
                            <div className="txt">
                                {hero.categoryUrl ? (
                                    <a className="tag" href={hero.categoryUrl}>{hero.category}</a>
                                ) : (
                                    <span className="tag">{hero.category}</span>
                                )}
                                {hero.type === 'opinion' && <span className="opinion-badge">Pointe de vue</span>}
                                <h1><a href={hero.url}>{hero.title}</a></h1>
                                <p>{hero.excerpt}</p>
                                <div className="big-bottom">
                                    <span>{new Intl.DateTimeFormat('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' }).format(new Date(hero.publishedAt))}</span>
                                    {heroSlides.length > 1 && (
                                        <div className="carousel-controls" aria-label="Navigation des articles à la une">
                                            <button type="button" onClick={() => changeSlide(-1)} aria-label="Article précédent"><span className="mi" aria-hidden="true">chevron_left</span></button>
                                            <span>{String(activeSlide + 1).padStart(2, '0')} / {String(heroSlides.length).padStart(2, '0')}</span>
                                            <button type="button" onClick={() => changeSlide(1)} aria-label="Article suivant"><span className="mi" aria-hidden="true">chevron_right</span></button>
                                        </div>
                                    )}
                                </div>
                            </div>
                            <span className="card-mark">Le Patriote</span>
                        </article>
                    ) : (
                        <article className="big big--empty">
                            <span className="bg-media bg-fallback" style={{ background: 'linear-gradient(135deg,#0a7a3f,#0f2a1c 70%)' }} />
                            <span className="big-shade" />
                            <div className="txt">
                                <span className="tag">Le Patriote</span>
                                <h1>Aucun article n’est publié pour le moment.</h1>
                                <p>Revenez bientôt découvrir l’actualité.</p>
                            </div>
                        </article>
                    )}
                    <div className="col">
                        {sideArticles.map((article, index) => (
                            <SideStory key={article.id} article={article} index={index} />
                        ))}
                        {sideArticles.length < 2 && Array.from({ length: 2 - sideArticles.length }).map((_, i) => (
                            <a className="side side--empty" key={`empty-${i}`} href={homeUrl}>
                                <span className="bg-media bg-fallback" style={{ background: sideGradient(i + 2) }} />
                                <span className="side-shade" />
                                <div className="txt">
                                    <span className="tag">À la une</span>
                                    <h3>Les prochaines actualités apparaîtront ici.</h3>
                                </div>
                            </a>
                        ))}
                    </div>
                </div>

                <main className="w main-grid" id="contenu">
                    <div>
                        {search && (
                            <div className="search-summary">
                                Résultats de recherche pour <strong>« {search} »</strong>
                                <a href={homeUrl}>Effacer</a>
                            </div>
                        )}

                        {categorySections.map((section, index) => (
                            <section className="sec rev" key={section.name}>
                                <h2>{section.name} <a href={section.url}>Tout voir</a></h2>
                                <div className="grid">
                                    {section.articles.map((article) => <ArticleCard key={article.id} article={article} csrfToken={csrfToken} />)}
                                </div>
                            </section>
                        ))}

                        <NativeAd position="homepage" />
                        <AdSense position="header" />

                        {liveScores.length > 0 && (
                            <section className="sec rev" aria-labelledby="scores-heading">
                                <h2 id="scores-heading">Scores en direct <a href="/scores">Tous les scores</a></h2>
                                <div className="scores-live">
                                    {liveScores.map((match, index) => (
                                        <a key={`${match.league}-${match.home}-${index}`} href="/scores" className="sc-row">
                                            <span className="sc-league">{match.country ? `${match.country} · ` : ''}{match.league}</span>
                                            <span className="sc-match">{match.home}<b>{match.homeScore ?? 0} – {match.awayScore ?? 0}</b>{match.away}</span>
                                            <span className="sc-min">{match.statusLabel}</span>
                                        </a>
                                    ))}
                                </div>
                            </section>
                        )}

                        {pronostics.length > 0 && (
                            <section className="sec rev" aria-labelledby="pronostics-heading">
                                <h2 id="pronostics-heading">Pronostics du week-end</h2>
                                <div className="pg">
                                    {pronostics.map((pronostic) => <PronosticCard key={pronostic.id} pronostic={pronostic} />)}
                                </div>
                                {pronosticStats && (
                                    <div className="rel">
                                        <div className="donut" style={{ background: `conic-gradient(var(--green) ${pronosticStats.overall}%, var(--line) ${pronosticStats.overall}%)` }}>
                                            <span><div>{pronosticStats.overall} %<small>réussite</small></div></span>
                                        </div>
                                        <div>
                                            {pronosticStats.sports.map((sport) => (
                                                <div className="hb" key={sport.name}>
                                                    <div><span>{sport.name}</span><span>{sport.rate} %</span></div>
                                                    <span className="tr"><i style={{ '--w': `${sport.rate}%` }} /></span>
                                                </div>
                                            ))}
                                        </div>
                                    </div>
                                )}
                            </section>
                        )}

                        {jobOffers.length > 0 && (
                            <section className="sec rev" id="offres" aria-labelledby="offres-heading">
                                <h2 id="offres-heading">Offres et opportunités <a href="/emplois">Toutes les offres</a></h2>
                                <div className="chips" role="group" aria-label="Filtrer les offres">
                                    <button type="button" className={`chip${offerFilter === 'all' ? ' on' : ''}`} onClick={() => setOfferFilter('all')}>Toutes</button>
                                    {offerGroups.includes('emploi') && <button type="button" className={`chip${offerFilter === 'emploi' ? ' on' : ''}`} onClick={() => setOfferFilter('emploi')}>Emploi</button>}
                                    {offerGroups.includes('bourse') && <button type="button" className={`chip${offerFilter === 'bourse' ? ' on' : ''}`} onClick={() => setOfferFilter('bourse')}>Bourses</button>}
                                    {offerGroups.includes('appel') && <button type="button" className={`chip${offerFilter === 'appel' ? ' on' : ''}`} onClick={() => setOfferFilter('appel')}>Appels d’offres</button>}
                                </div>
                                <div className="ol">
                                    {jobOffers.map((offer) => <OfferCard key={offer.id} offer={offer} filter={offerFilter} />)}
                                </div>
                                <div className="cta">
                                    <div>
                                        <b>Vous recrutez ou vous lancez un appel d’offres ?</b>
                                        <p>Publiez votre annonce et touchez nos lecteurs.</p>
                                    </div>
                                    <a className="btn" href="/emplois/soumettre">{ui['footer.publish_offer'] || 'Publier une offre'}</a>
                                </div>
                            </section>
                        )}

                        <section className="sec rev">
                            <h2>{search ? 'Articles trouvés' : 'Dernières actualités'} <a href={homeUrl}>Tout voir</a></h2>
                            {latestArticles.length > 0 ? (
                                <div className="grid">
                                    {latestArticles.map((article) => <ArticleCard key={article.id} article={article} csrfToken={csrfToken} />)}
                                </div>
                            ) : (
                                <p className="empty-state">
                                    {search ? 'Aucun article ne correspond à votre recherche.' : 'Les prochains articles apparaîtront ici dès leur publication.'}
                                </p>
                            )}
                        </section>

                        {advertisements.some((advertisement) => advertisement.placement === 'home') && (
                            <aside className="advertisement-strip" aria-label="Publicité">
                                {advertisements.filter((advertisement) => advertisement.placement === 'home').map((advertisement, index) => (
                                    <a key={`${advertisement.url}-${index}`} href={advertisement.url} target="_blank" rel="noopener noreferrer" aria-label={advertisement.title}>
                                        <span className="ad-label">PUBLICITÉ</span>
                                        <img src={advertisement.image} alt={advertisement.title} loading="lazy" decoding="async" />
                                    </a>
                                ))}
                            </aside>
                        )}

                        <section className="sec rev">
                            <h2>Sélection de la rédaction <a href={homeUrl}>Voir aussi</a></h2>
                            {popularList.length > 0 ? (
                                popularList.slice(0, 4).map((article) => (
                                    <a className="row" key={article.id} href={article.url}>
                                        <div className="row-img">
                                            {article.image
                                                ? <img src={article.image} alt="" loading="lazy" decoding="async" />
                                                : <span className="row-img-fallback" style={{ background: sideGradient(article.id) }} />}
                                        </div>
                                        <div>
                                            <span className="k">{article.category}</span>
                                            {article.type === 'opinion' && <span className="opinion-badge">Pointe de vue</span>}
                                            <h3>{article.title}</h3>
                                            <div className="meta"><EyeIcon /> {new Intl.NumberFormat('fr-FR').format(article.views)} vues · {formatDate(article.publishedAt)}</div>
                                        </div>
                                    </a>
                                ))
                            ) : (
                                <p className="empty-state">La sélection de la rédaction apparaîtra ici.</p>
                            )}
                        </section>

                        <div className="cta">
                            <div>
                                <b>Emplois, stages et opportunités</b>
                                <p>Postulez aux offres publiées par la rédaction et nos partenaires.</p>
                            </div>
                            <a className="btn" href="/emplois">Voir les offres</a>
                        </div>
                    </div>

                    <aside>
                        <div className="box">
                            <h4>{ui['common.most_read'] || 'Les plus lus'}</h4>
                            <div className="tabs" role="tablist">
                                <button type="button" role="tab" id="tab-populaires" aria-controls="pane-populaires" aria-selected={popularTab === 0} className={popularTab === 0 ? 'on' : ''} onClick={() => setPopularTab(0)}>{ui['common.popular'] || 'Populaires'}</button>
                                <button type="button" role="tab" id="tab-recents" aria-controls="pane-recents" aria-selected={popularTab === 1} className={popularTab === 1 ? 'on' : ''} onClick={() => setPopularTab(1)}>{ui['common.recent'] || 'Récents'}</button>
                                <span className="ind" style={{ transform: `translateX(${popularTab * 100}%)` }} />
                            </div>
                            <div className={`pane${popularTab === 0 ? ' on' : ''}`} role="tabpanel" id="pane-populaires" aria-labelledby="tab-populaires" tabIndex={0}>
                                {popularList.length > 0 ? popularList.slice(0, 5).map((article, index) => (
                                    <a key={article.id} href={article.url}>
                                        <b>{index + 1}</b>
                                        <span>{article.title}</span>
                                    </a>
                                )) : <p className="pane-empty">Aucun article pour le moment.</p>}
                            </div>
                            <div className={`pane${popularTab === 1 ? ' on' : ''}`} role="tabpanel" id="pane-recents" aria-labelledby="tab-recents" tabIndex={0}>
                                {recentList.length > 0 ? recentList.map((article) => (
                                    <a key={article.id} href={article.url}>
                                        <b>•</b>
                                        <span>{article.title}</span>
                                    </a>
                                )) : <p className="pane-empty">Aucun article récent.</p>}
                            </div>
                        </div>

                        <div className="box">
                            <h4>{ui['common.newsletter_title'] || 'Newsletter'}</h4>
                            <div className="nl">
                                <p>Recevez l’essentiel de l’actualité chaque matin.</p>
                                <form method="post" action={newsletterUrl}>
                                    <input type="hidden" name="_token" value={csrfToken} />
                                    <label className="sr-only" htmlFor="newsletter-email">Votre adresse e-mail</label>
                                    <input id="newsletter-email" type="email" name="email" placeholder="Votre adresse e-mail" required />
                                    {allCategories && allCategories.length > 0 && (
                                        <div className="nl-categories">
                                            <p className="nl-categories-label">Rubriques qui vous intéressent :</p>
                                            {allCategories.map(cat => (
                                                <label key={cat.id} className="nl-category">
                                                    <input type="checkbox" name="categories[]" value={cat.id} />
                                                    <span>{cat.name}</span>
                                                </label>
                                            ))}
                                        </div>
                                    )}
                                    <button className="btn" type="submit">{ui['common.subscribe'] || 'S’abonner'}</button>
                                </form>
                            </div>
                        </div>

                        {advertisements.filter((advertisement) => advertisement.placement === 'sidebar').map((advertisement, index) => (
                            <a className="pub" key={`${advertisement.url}-${index}`} href={advertisement.url} target="_blank" rel="noopener noreferrer" aria-label={advertisement.title}>
                                <span className="ad-label">PUBLICITÉ</span>
                                <img src={advertisement.image} alt={advertisement.title} loading="lazy" decoding="async" />
                            </a>
                        ))}
                    </aside>
                </main>

                {advertisements.filter((advertisement) => advertisement.placement === 'footer').length > 0 && (
                    <aside className="footer-ad-strip" aria-label="Publicité">
                        {advertisements.filter((advertisement) => advertisement.placement === 'footer').map((advertisement, index) => (
                            <a key={`${advertisement.url}-${index}`} href={advertisement.url} target="_blank" rel="noopener noreferrer" aria-label={advertisement.title}>
                                <span className="ad-label">PUBLICITÉ</span>
                                <img src={advertisement.image} alt={advertisement.title} loading="lazy" decoding="async" />
                            </a>
                        ))}
                    </aside>
                )}

                <footer>
                    <div className="w cols">
                        <div className="fcol-brand">
                            <Link className="flogo" href={homeUrl}>
                                <img src={siteAppearance.logo || '/images/logo.png'} alt="" loading="lazy" decoding="async" />
                                <span className="flogo-text">LE <b>PATRIOTE</b></span>
                            </Link>
                            <p className="fslogan">{siteAppearance.slogan || 'L’information qui engage'}</p>
                        </div>
                        <div>
                            <h5>{ui['footer.categories'] || 'Rubriques'}</h5>
                            {categories.slice(0, 6).map((category) => (
                                <a key={category.id} href={category.url}>{category.name}</a>
                            ))}
                            <a href="/rubriques" style={{ fontWeight: 700 }}>Toutes les rubriques →</a>
                        </div>
                        <div>
                            <h5>{ui['footer.site'] || 'Liens rapides'}</h5>
                            <a href={homeUrl}>{ui['nav.home'] || 'Accueil'}</a>
                            <a href="/emplois">{ui['nav.jobs'] || 'Emplois & Stages'}</a>
                            <a href="#newsletter">{ui['nav.newsletter'] || 'Newsletter'}</a>
                        </div>
                        {footerLinks.length > 0 && (
                            <div>
                                <h5>{ui['footer.links'] || 'Liens & réseaux'}</h5>
                                {footerLinks.map((link, i) => (
                                    <a key={i} href={link.url} {...(link.opens_new_tab ? { target: '_blank', rel: 'noopener noreferrer' } : {})}>
                                        {link.icon && <span className="mi" style={{ fontSize: 15, verticalAlign: -3 }} aria-hidden="true">{link.icon}</span>}{link.label}
                                    </a>
                                ))}
                            </div>
                        )}
                        <div>
                            <h5>{ui['footer.contact'] || 'Contact'}</h5>
                            <a href="/contact">{ui['footer.contact_page'] || 'Contactez la rédaction'}</a>
                            <a href="/emplois/soumettre">{ui['footer.publish_offer'] || 'Publier une offre'}</a>
                            {contactInfo?.phone && <a href={`tel:${contactInfo.phone.replace(/[^+\d]/g, '')}`}>{contactInfo.phone}</a>}
                            {contactInfo?.email && <a href={`mailto:${contactInfo.email}`}>{contactInfo.email}</a>}
                        </div>
                        <div>
                            <h5>{ui['footer.legal'] || 'Légal'}</h5>
                            <a href="/mentions-legales">{ui['footer.legal_mentions'] || 'Mentions légales'}</a>
                            <a href="/confidentialite">{ui['footer.legal_privacy'] || 'Confidentialité'}</a>
                            <a href="/cgu">{ui['footer.legal_cgu'] || 'Conditions d’utilisation'}</a>
                            <a href="#" onClick={(e) => { e.preventDefault(); setCookieBannerOpen(true); }}>Cookies</a>
                        </div>
                    </div>
                    <div className="w c">
                        © {new Date().getFullYear()} Le Patriote — Tous droits réservés.
                    </div>
                </footer>

                <button id="up" className={showTop ? 's' : ''} type="button" aria-label={ui['common.back_to_top'] || 'Retour en haut'} onClick={() => window.scrollTo({ top: 0, behavior: 'smooth' })}><span className="mi" aria-hidden="true">arrow_upward</span></button>

                {cookieBannerOpen && (
                    <div className="lp-cookie show" role="dialog" aria-live="polite" aria-label="Consentement aux cookies">
                        <div className="lp-cookie-text">
                            <strong>Cookies &amp; données personnelles</strong>
                            {' '}Nous utilisons des cookies techniques nécessaires au site et, avec votre accord, des cookies de mesure d’audience (Google Analytics / Matomo).
                            {' '}<a href="/confidentialite">Politique de confidentialité</a>
                        </div>
                        <div className="lp-cookie-actions">
                            <button type="button" className="lp-cookie-btn lp-cookie-refuse" onClick={() => chooseCookieConsent('refused')}>Refuser</button>
                            <button type="button" className="lp-cookie-btn lp-cookie-accept" onClick={() => chooseCookieConsent('accepted')}>Tout accepter</button>
                        </div>
                    </div>
                )}
            </div>
        </>
    );
}
