import React, { useEffect, useRef, useState } from 'react';
import { Head, Link } from '@inertiajs/react';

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

function LockIcon() {
    return (
        <svg aria-hidden="true" viewBox="0 0 24 24">
            <rect x="4" y="10" width="16" height="11" rx="2" />
            <path d="M8 10V7a4 4 0 0 1 8 0v3m-4 5v2" />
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
                    ? <img src={article.image} alt="" loading="lazy" />
                    : article.video
                        ? <span className="video-tag">▶ Vidéo</span>
                        : null}
            </a>
            <div className="card-body">
                {article.categoryUrl ? (
                    <a className="k" href={article.categoryUrl}>{article.category}</a>
                ) : (
                    <span className="k">{article.category}</span>
                )}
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
                ? <img className="side-img" src={image} alt="" loading="lazy" />
                : <span className="side-bg" style={{ background: sideGradient(index) }} />}
            <span className="side-shade" />
            <div className="txt">
                <span className="tag">{article.category}</span>
                <h3>{article.title}</h3>
            </div>
            <span className="side-mark">Le Patriote</span>
        </a>
    );
}

export default function Welcome({
    heroArticles = [],
    relatedArticles = [],
    latestArticles = [],
    breakingItems = [],
    breakingLabel = 'FLASH INFO',
    categories = [],
    countries = [],
    selectedCountry = null,
    advertisements = [],
    search = '',
    csrfToken,
    homeUrl,
    newsletterUrl,
    adminUrl,
    currentDate,
    siteAppearance = {},
}) {
    const [activeSlide, setActiveSlide] = useState(0);
    const [activeAdSlide, setActiveAdSlide] = useState(0);
    const [adOpen, setAdOpen] = useState(advertisements.length > 0);
    const [canCloseAd, setCanCloseAd] = useState(false);
    const [pauseAdSlides, setPauseAdSlides] = useState(false);
    const [popularTab, setPopularTab] = useState(0);
    const adDialogRef = useRef(null);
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

    return (
        <>
            <Head title="Accueil" />

            <div className="news-site" style={{ '--green': siteAppearance.primaryColor || '#0a7a3f', '--red': siteAppearance.accentColor || '#c8202f' }}>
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
                                <img className="ad-modal-image" src={ad.image} alt="" />
                            </a>
                            <div className="ad-modal-footer">
                                <div>
                                    <h2 id="ad-modal-title">{ad.title}</h2>
                                    <p id="ad-modal-description">Découvrez cette offre proposée aux lecteurs du Patriote.</p>
                                </div>
                                {advertisements.length > 1 && (
                                    <div className="ad-modal-controls" aria-label="Navigation des publicités">
                                        <button type="button" onClick={() => changeAdSlide(-1)} aria-label="Publicité précédente">←</button>
                                        <span aria-live="polite">{activeAdSlide + 1} / {advertisements.length}</span>
                                        <button type="button" onClick={() => changeAdSlide(1)} aria-label="Publicité suivante">→</button>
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
                            <a href="#newsletter">Newsletter</a>
                            <a href="/emplois">Emplois &amp; Stages</a>
                            <a href={adminUrl}>Administration</a>
                        </span>
                    </div>
                </div>

                <header className="head">
                    <div className="w head-inner">
                        <Link className="brand" href={homeUrl} aria-label="Le Patriote, accueil">
                            <img className="lg" src={siteAppearance.logo || '/images/logo.png'} alt="" />
                            <span className="brand-text">LE <b>PATRIOTE</b></span>
                        </Link>
                        <p className={`slo${siteAppearance.font === 'sans' ? ' slo--sans' : ''}`}>{siteAppearance.slogan || 'L’information qui engage'}</p>
                        <form className="search" method="get" action={homeUrl} role="search">
                            <label className="sr-only" htmlFor="site-search">Rechercher une actualité</label>
                            <input id="site-search" name="q" type="search" defaultValue={search} placeholder="Rechercher une actualité..." />
                            <label className="sr-only" htmlFor="country-filter">Filtrer par pays</label>
                            <select id="country-filter" name="country" defaultValue={selectedCountry || ''} aria-label="Filtrer par pays">
                                <option value="">Tous les pays</option>
                                {countries.map((country) => <option key={country.id} value={country.id}>{country.name}</option>)}
                            </select>
                            <button type="submit" aria-label="Rechercher"><SearchIcon /></button>
                        </form>
                    </div>
                </header>

                <nav aria-label="Navigation principale">
                    <div className="w">
                        <ul>
                            <li className="on"><Link href={homeUrl}>Accueil</Link></li>
                            {categories.map((category) => (
                                <li key={category.id}><a href={category.url}>{category.name}</a></li>
                            ))}
                            <li><a href="/emplois">Emplois &amp; Stages</a></li>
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
                                <img className="bg-media" src={hero.slideImage} alt="" />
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
                                <h1><a href={hero.url}>{hero.title}</a></h1>
                                <p>{hero.excerpt}</p>
                                <div className="big-bottom">
                                    <span>{new Intl.DateTimeFormat('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' }).format(new Date(hero.publishedAt))}</span>
                                    {heroSlides.length > 1 && (
                                        <div className="carousel-controls" aria-label="Navigation des articles à la une">
                                            <button type="button" onClick={() => changeSlide(-1)} aria-label="Article précédent">←</button>
                                            <span>{String(activeSlide + 1).padStart(2, '0')} / {String(heroSlides.length).padStart(2, '0')}</span>
                                            <button type="button" onClick={() => changeSlide(1)} aria-label="Article suivant">→</button>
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

                <main className="w main-grid">
                    <div>
                        {search && (
                            <div className="search-summary">
                                Résultats de recherche pour <strong>« {search} »</strong>
                                <a href={homeUrl}>Effacer</a>
                            </div>
                        )}

                        <section className="sec">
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
                                        <img src={advertisement.image} alt={advertisement.title} loading="lazy" />
                                    </a>
                                ))}
                            </aside>
                        )}

                        <section className="sec">
                            <h2>Sélection de la rédaction <a href={homeUrl}>Voir aussi</a></h2>
                            {popularList.length > 0 ? (
                                popularList.slice(0, 4).map((article) => (
                                    <a className="row" key={article.id} href={article.url}>
                                        <div className="row-img">
                                            {article.image
                                                ? <img src={article.image} alt="" loading="lazy" />
                                                : <span className="row-img-fallback" style={{ background: sideGradient(article.id) }} />}
                                        </div>
                                        <div>
                                            <span className="k">{article.category}</span>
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
                            <h4>Les plus lus</h4>
                            <div className="tabs" role="tablist">
                                <button type="button" role="tab" aria-selected={popularTab === 0} className={popularTab === 0 ? 'on' : ''} onClick={() => setPopularTab(0)}>Populaires</button>
                                <button type="button" role="tab" aria-selected={popularTab === 1} className={popularTab === 1 ? 'on' : ''} onClick={() => setPopularTab(1)}>Récents</button>
                                <span className="ind" style={{ transform: `translateX(${popularTab * 100}%)` }} />
                            </div>
                            <div className={`pane${popularTab === 0 ? ' on' : ''}`}>
                                {popularList.length > 0 ? popularList.slice(0, 5).map((article, index) => (
                                    <a key={article.id} href={article.url}>
                                        <b>{index + 1}</b>
                                        <span>{article.title}</span>
                                    </a>
                                )) : <p className="pane-empty">Aucun article pour le moment.</p>}
                            </div>
                            <div className={`pane${popularTab === 1 ? ' on' : ''}`}>
                                {recentList.length > 0 ? recentList.map((article) => (
                                    <a key={article.id} href={article.url}>
                                        <b>•</b>
                                        <span>{article.title}</span>
                                    </a>
                                )) : <p className="pane-empty">Aucun article récent.</p>}
                            </div>
                        </div>

                        <div className="box">
                            <h4>Newsletter</h4>
                            <div className="nl">
                                <p>Recevez l’essentiel de l’actualité chaque matin.</p>
                                <form method="post" action={newsletterUrl}>
                                    <input type="hidden" name="_token" value={csrfToken} />
                                    <label className="sr-only" htmlFor="newsletter-email">Votre adresse e-mail</label>
                                    <input id="newsletter-email" type="email" name="email" placeholder="Votre adresse e-mail" required />
                                    <button className="btn" type="submit">S’abonner</button>
                                </form>
                            </div>
                        </div>

                        {advertisements.filter((advertisement) => advertisement.placement === 'sidebar').map((advertisement, index) => (
                            <a className="pub" key={`${advertisement.url}-${index}`} href={advertisement.url} target="_blank" rel="noopener noreferrer" aria-label={advertisement.title}>
                                <span className="ad-label">PUBLICITÉ</span>
                                <img src={advertisement.image} alt={advertisement.title} loading="lazy" />
                            </a>
                        ))}
                    </aside>
                </main>

                {advertisements.filter((advertisement) => advertisement.placement === 'footer').length > 0 && (
                    <aside className="footer-ad-strip" aria-label="Publicité">
                        {advertisements.filter((advertisement) => advertisement.placement === 'footer').map((advertisement, index) => (
                            <a key={`${advertisement.url}-${index}`} href={advertisement.url} target="_blank" rel="noopener noreferrer" aria-label={advertisement.title}>
                                <span className="ad-label">PUBLICITÉ</span>
                                <img src={advertisement.image} alt={advertisement.title} loading="lazy" />
                            </a>
                        ))}
                    </aside>
                )}

                <footer>
                    <div className="w cols">
                        <div className="fcol-brand">
                            <Link className="flogo" href={homeUrl}>
                                <img src={siteAppearance.logo || '/images/logo.png'} alt="" />
                                <span className="flogo-text">LE <b>PATRIOTE</b></span>
                            </Link>
                            <p className="fslogan">{siteAppearance.slogan || 'L’information qui engage'}</p>
                        </div>
                        <div>
                            <h5>Rubriques</h5>
                            {categories.slice(0, 6).map((category) => (
                                <a key={category.id} href={category.url}>{category.name}</a>
                            ))}
                        </div>
                        <div>
                            <h5>Le site</h5>
                            <a href={homeUrl}>Accueil</a>
                            <a href="/emplois">Emplois &amp; Stages</a>
                            <a href="#newsletter">Newsletter</a>
                            <a href={adminUrl}>Administration</a>
                        </div>
                        <div>
                            <h5>Contact</h5>
                            <a href="mailto:contact@lepatriote.local">contact@lepatriote.local</a>
                            <a href="/emplois">Publier une offre</a>
                        </div>
                    </div>
                    <div className="w c">
                        © {new Date().getFullYear()} Le Patriote — Tous droits réservés.
                    </div>
                </footer>
            </div>
        </>
    );
}
