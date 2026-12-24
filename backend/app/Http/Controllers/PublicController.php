<?php

namespace App\Http\Controllers;

use App\Mail\TransactionalMail;
use App\Models\Advertisement;
use App\Models\Article;
use App\Models\ArticleLike;
use App\Models\BreakingNews;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Country;
use App\Models\FooterLink;
use App\Models\JobOffer;
use App\Models\Media;
use App\Models\Pronostic;
use App\Models\Setting;
use App\Services\SportsScoreService;
use App\Support\ModerationNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Inertia\Inertia;

class PublicController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'integer', 'exists:countries,id'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
        ]);
        $search = trim($filters['q'] ?? '');
        $countryId = $filters['country'] ?? null;
        $categoryId = $filters['category'] ?? null;
        $searchArticles = fn () => $this->publishedArticles()
            ->when($countryId, fn ($query) => $query->where('country_id', $countryId))
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->when($search !== '', function ($query) use ($search) {
                if (\Illuminate\Support\Facades\DB::connection()->getDriverName() === 'mysql') {
                    $query->whereRaw('MATCH(title, excerpt, content) AGAINST (? IN NATURAL LANGUAGE MODE)', [$search]);
                } else {
                    $query->where(function ($query) use ($search) {
                        $query->where('title', 'like', "%{$search}%")
                            ->orWhere('excerpt', 'like', "%{$search}%")
                            ->orWhere('content', 'like', "%{$search}%");
                    });
                }
            });

        $heroArticles = $searchArticles()
            ->with(['category', 'author', 'country', 'media'])
            ->where(function ($query) {
                $query->where('is_featured', true)
                    ->orWhereNotNull('featured_image')
                    ->orWhereHas('media', fn ($query) => $query->whereIn('collection_name', ['gallery', 'video']));
            })
            ->orderByDesc('is_featured')
            ->orderByRaw("CASE WHEN featured_image IS NULL OR featured_image = '' THEN 1 ELSE 0 END")
            ->latest()
            ->get();
        if ($heroArticles->count() < 3) {
            $heroArticles = $heroArticles->concat(
                $searchArticles()
                    ->with(['category', 'author', 'country', 'media'])
                    ->whereNotIn('id', $heroArticles->modelKeys())
                    ->latest()
                    ->take(3 - $heroArticles->count())
                    ->get()
            );
        }
        $heroArticleIds = $heroArticles->modelKeys();

        $latestArticles = $searchArticles()
            ->with(['category', 'country', 'media'])
            ->when($search === '' && $heroArticleIds !== [], fn ($query) => $query->whereNotIn('id', $heroArticleIds))
            ->latest()
            ->take(6)
            ->get();

        $relatedArticles = $heroArticleIds === []
            ? collect()
            : $searchArticles()
                ->with(['category', 'country', 'media'])
                ->where('category_id', $heroArticles->first()->category_id)
                ->whereNotIn('id', $heroArticleIds)
                ->orderByDesc('views_count')
                ->latest()
                ->take(3)
                ->get();

        if ($relatedArticles->count() < 3) {
            $relatedArticles = $relatedArticles->concat(
                $searchArticles()
                    ->with(['category', 'country', 'media'])
                    ->when($heroArticleIds !== [], fn ($query) => $query->whereNotIn('id', $heroArticleIds))
                    ->whereNotIn('id', $relatedArticles->pluck('id')->all())
                    ->orderByDesc('views_count')
                    ->latest()
                    ->take(3 - $relatedArticles->count())
                    ->get()
            );
        }

        $sectionCategoryIds = $this->publishedArticles()
            ->whereNotNull('category_id')
            ->distinct()
            ->pluck('category_id');

        $categorySections = Category::active()
            ->whereIn('id', $sectionCategoryIds)
            ->orderBy('order')
            ->orderBy('name')
            ->take(2)
            ->get()
            ->map(function (Category $sectionCategory) {
                $articles = $this->publishedArticles()
                    ->with(['category', 'media'])
                    ->where('category_id', $sectionCategory->id)
                    ->latest()
                    ->take(3)
                    ->get();

                return [
                    'name' => $sectionCategory->name,
                    'url' => route('category.show', $sectionCategory->slug),
                    'articles' => $articles,
                ];
            })
            ->filter(fn (array $section) => $section['articles']->isNotEmpty())
            ->values();

        $breakingItems = BreakingNews::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->take(12)
            ->get(['id', 'text', 'url']);

        $categories = Category::active()
            ->whereNull('parent_id')
            ->with(['children' => fn ($query) => $query->where('is_active', true)->orderBy('order')->orderBy('name')])
            ->orderBy('order')
            ->orderBy('name')
            ->get();
        $allCategories = Category::active()->orderBy('order')->orderBy('name')->get();
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        $advertisements = Advertisement::currentlyVisible()
            ->orderBy('sort_order')
            ->latest()
            ->get()
            ->map(fn (Advertisement $advertisement) => [
                'title' => $advertisement->title,
                'image' => asset('storage/'.$advertisement->image_path),
                'url' => $advertisement->target_url,
                'placement' => $advertisement->placement,
            ]);
        $articleIds = $heroArticles->modelKeys();
        $articleIds = array_merge(
            $articleIds,
            $relatedArticles->pluck('id')->all(),
            $latestArticles->pluck('id')->all(),
            $categorySections->flatMap(fn (array $section) => $section['articles']->modelKeys())->all()
        );
        $visitorToken = ArticleLike::visitorToken();
        $likedArticleIds = ArticleLike::query()
            ->where('visitor_token', $visitorToken)
            ->whereIn('article_id', $articleIds)
            ->pluck('article_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $jobOffers = JobOffer::active()
            ->orderByRaw('deadline IS NULL')
            ->orderBy('deadline')
            ->latest()
            ->take(6)
            ->get()
            ->map(fn (JobOffer $offer) => [
                'id' => $offer->id,
                'title' => $offer->title,
                'type' => $offer->job_type,
                'typeLabel' => $offer->typeLabel(),
                'group' => in_array($offer->job_type, ['bourse', 'appel'], true) ? $offer->job_type : 'emploi',
                'company' => $offer->company,
                'location' => $offer->location,
                'contract' => $offer->contract_type,
                'deadline' => $offer->deadline?->format('d/m/Y'),
                'isNew' => $offer->created_at->gte(now()->subDays(7)),
                'url' => route('jobs.show', $offer->slug),
            ]);

        $pronostics = Pronostic::upcoming()
            ->orderBy('match_at')
            ->take(3)
            ->get()
            ->map(fn (Pronostic $pronostic) => [
                'id' => $pronostic->id,
                'homeTeam' => $pronostic->home_team,
                'awayTeam' => $pronostic->away_team,
                'sport' => $pronostic->sport,
                'matchAt' => $pronostic->match_at->toIso8601String(),
                'homePct' => (int) $pronostic->home_pct,
                'drawPct' => (int) $pronostic->draw_pct,
                'awayPct' => (int) $pronostic->away_pct,
                'homeForm' => $pronostic->formDots($pronostic->home_form),
                'awayForm' => $pronostic->formDots($pronostic->away_form),
                'analysisUrl' => $pronostic->analysis_url,
            ]);

        $decidedPronostics = Pronostic::decided()->get(['sport', 'is_correct']);
        $pronosticStats = null;
        if ($decidedPronostics->isNotEmpty()) {
            $won = $decidedPronostics->filter->is_correct->count();
            $pronosticStats = [
                'overall' => (int) round($won / $decidedPronostics->count() * 100),
                'sports' => $decidedPronostics
                    ->groupBy('sport')
                    ->map(fn ($group, $sport) => [
                        'name' => $sport,
                        'rate' => (int) round($group->filter->is_correct->count() / $group->count() * 100),
                    ])
                    ->sortByDesc('rate')
                    ->take(3)
                    ->values(),
            ];
        }

        $slides = [];
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('slides')) {
                $slides = \App\Models\Slide::active()->get()->map(fn (\App\Models\Slide $slide) => [
                    'id' => $slide->id,
                    'title' => $slide->title,
                    'description' => $slide->description,
                    'image' => $slide->image_path ? asset('storage/' . $slide->image_path) : null,
                    'link' => $slide->link,
                    'linkText' => $slide->link_text,
                ]);
            }
        } catch (\Exception $e) {
            // Si erreur, slides reste vide array
            $slides = [];
        }

        return Inertia::render('Welcome', [
            'heroArticles' => $heroArticles->map(fn (Article $article) => $this->articleForFrontend($article, $likedArticleIds)),
            'relatedArticles' => $relatedArticles->map(fn (Article $article) => $this->articleForFrontend($article, $likedArticleIds)),
            'latestArticles' => $latestArticles->map(fn (Article $article) => $this->articleForFrontend($article, $likedArticleIds)),
            'categorySections' => $categorySections->map(fn (array $section) => [
                'name' => $section['name'],
                'url' => $section['url'],
                'articles' => $section['articles']->map(fn (Article $article) => $this->articleForFrontend($article, $likedArticleIds)),
            ]),
            'jobOffers' => $jobOffers,
            'pronostics' => $pronostics,
            'liveScores' => app(SportsScoreService::class)->liveSummary(),
            'pronosticStats' => $pronosticStats,
            'breakingItems' => $breakingItems,
            'breakingLabel' => Setting::get('breaking_news_label', 'LE FIL INFO'),
            'footerLinks' => FooterLink::active()->ordered()->get(['label', 'url', 'icon', 'opens_new_tab']),
            'contactInfo' => [
                'phone' => Setting::get('contact_phone'),
                'email' => Setting::get('contact_email'),
            ],
            'socialLinks' => collect([
                'social_facebook', 'social_x', 'social_youtube', 'social_instagram',
                'social_tiktok', 'social_whatsapp', 'social_linkedin',
            ])->map(fn ($key) => \App\Models\Setting::get($key))->filter()->values(),
            'categories' => $categories->map(fn (Category $category) => [
                'id' => $category->id,
                'name' => $category->name,
                'url' => route('category.show', $category->slug),
                'children' => $category->children->map(fn (Category $child) => [
                    'id' => $child->id,
                    'name' => $child->name,
                    'url' => route('category.show', $child->slug),
                ])->values(),
            ]),
            'allCategories' => $allCategories->map(fn (Category $category) => [
                'id' => $category->id,
                'name' => $category->name,
            ]),
            'countries' => $countries->map(fn (Country $country) => [
                'id' => $country->id,
                'name' => $country->name,
            ]),
            'selectedCountry' => $countryId ? (int) $countryId : null,
            'selectedCategory' => $categoryId ? (int) $categoryId : null,
            'slides' => $slides,
            'advertisements' => $advertisements,
            'search' => $search,
            'adsense' => [
                'enabled' => \App\Models\Setting::get('adsense_enabled', '0') === '1',
                'globalCode' => htmlspecialchars_decode(\App\Models\Setting::get('adsense_global_code', ''), ENT_QUOTES),
                'metaTag' => \App\Models\Setting::get('adsense_meta_tag', ''),
            ],
            'analytics' => array_filter([
                'ga_id' => \App\Models\Setting::get('analytics_ga_id') ?: config('analytics.ga_id'),
                'matomo_url' => \App\Models\Setting::get('analytics_matomo_url') ?: config('analytics.matomo_url'),
                'matomo_id' => \App\Models\Setting::get('analytics_matomo_id') ?: config('analytics.matomo_id'),
            ]),
            'seo' => [
                'name' => config('site.name'),
                'description' => config('site.description'),
                'image' => asset(config('site.image')),
                'url' => route('home'),
            ],
            'csrfToken' => csrf_token(),
            'homeUrl' => route('home'),
            'newsletterUrl' => route('newsletter.subscribe'),
            'adminUrl' => route('dashboard'),
            'currentDate' => now()->locale('fr')->translatedFormat('l d F Y'),
            'siteAppearance' => [
                'logo' => Setting::get('logo') ? asset('storage/'.Setting::get('logo')) : asset('images/logo.png'),
                'slogan' => Setting::get('brand_slogan', 'L’information qui engage'),
                'font' => Setting::get('brand_font', 'serif'),
                'primaryColor' => Setting::get('primary_color', '#0a7a3f'),
                'accentColor' => Setting::get('accent_color', '#c8202f'),
            ],
        ]);
    }

    public function show(Request $request, $slug)
    {
        $article = $this->publishedArticles()
            ->where('slug', $slug)
            ->with([
                'category',
                'author',
                'tags',
                'media',
                'comments' => fn ($query) => $query->approved()->whereNull('parent_id')->latest()
                    ->with(['replies' => fn ($reply) => $reply->approved()->oldest()->with('user:id,name,role')]),
            ])
            ->firstOrFail();

        $this->countUniqueView($request, 'article', $article->id, fn () => $article->increment('views_count'));

        $relatedArticles = $this->publishedArticles()
            ->with(['category', 'media'])
            ->where('category_id', $article->category_id)
            ->whereKeyNot($article->getKey())
            ->latest()
            ->take(3)
            ->get();

        $categories = Category::active()
            ->orderBy('order')
            ->orderBy('name')
            ->get();
        $countries = Country::where('is_active', true)->orderBy('name')->get();

        $wordCount = count(preg_split(
            '/\s+/u',
            trim(strip_tags($article->content)),
            -1,
            PREG_SPLIT_NO_EMPTY
        ) ?: []);
        $readingTime = $article->reading_time ?: max(1, (int) ceil($wordCount / 220));

        return view('public.article', compact('article', 'relatedArticles', 'categories', 'countries', 'readingTime'));
    }

    public function category(Request $request, $slug)
    {
        $category = Category::active()->where('slug', $slug)->firstOrFail();
        $sort = $request->query('sort', 'recent');
        $sort = in_array($sort, ['recent', 'views', 'oldest'], true) ? $sort : 'recent';

        $articles = $this->publishedArticles()
            ->with(['category', 'author', 'media'])
            ->where('category_id', $category->id)
            ->when($sort === 'views', fn ($query) => $query->orderByDesc('views_count')->latest())
            ->when($sort === 'oldest', fn ($query) => $query->oldest())
            ->when($sort === 'recent', fn ($query) => $query->latest())
            ->paginate(10)
            ->withQueryString();

        $categories = Category::active()
            ->orderBy('order')
            ->orderBy('name')
            ->get();

        return view('public.category', compact('category', 'articles', 'categories', 'sort'));
    }

    public function rubriques()
    {
        $publishedCount = fn ($query) => $query
            ->where('status', 'published')
            ->where('published_at', '<=', now());

        $categories = Category::active()
            ->whereNull('parent_id')
            ->with([
                'children' => fn ($query) => $query->where('is_active', true)
                    ->orderBy('order')
                    ->orderBy('name')
                    ->withCount(['articles' => $publishedCount]),
            ])
            ->withCount(['articles' => $publishedCount])
            ->orderBy('order')
            ->orderBy('name')
            ->get()
            ->map(function (Category $category) {
                $category->total_articles_count = $category->articles_count
                    + $category->children->sum('articles_count');

                return $category;
            });

        return view('public.rubriques', compact('categories'));
    }

    public function scores(SportsScoreService $scores)
    {
        $data = $scores->today();

        return view('public.scores', [
            'groups' => $data['groups'],
            'liveCount' => $data['liveCount'],
            'updatedAt' => $data['updatedAt'] ?? null,
            'enabled' => $scores->enabled(),
            'error' => $data['error'] ?? false,
        ]);
    }

    public function jobs(Request $request)
    {
        $type = $request->query('type');

        $offers = JobOffer::active()
            ->when($type && array_key_exists($type, JobOffer::TYPES), fn ($query) => $query->where('job_type', $type))
            ->orderByRaw('deadline IS NULL')
            ->orderBy('deadline')
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::active()
            ->orderBy('order')
            ->orderBy('name')
            ->get();

        return view('public.jobs', [
            'offers' => $offers,
            'types' => JobOffer::TYPES,
            'selectedType' => $type,
            'categories' => $categories,
        ]);
    }

    public function feed()
    {
        $articles = $this->publishedArticles()
            ->with('category')
            ->latest('published_at')
            ->take(30)
            ->get();

        $items = $articles->map(function (Article $article) {
            $url = route('article.show', $article->slug);
            $description = \Illuminate\Support\Str::limit(strip_tags($article->excerpt ?: $article->content), 300);

            return '<item>'
                .'<title><![CDATA['.$article->title.']]></title>'
                .'<link>'.$url.'</link>'
                .'<guid isPermaLink="true">'.$url.'</guid>'
                .'<pubDate>'.$article->published_at->toRfc2822String().'</pubDate>'
                .($article->category ? '<category><![CDATA['.$article->category->name.']]></category>' : '')
                .'<description><![CDATA['.$description.']]></description>'
                .'</item>';
        })->implode('');

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'
            .'<rss version="2.0"><channel>'
            .'<title><![CDATA['.config('site.name').']]></title>'
            .'<link>'.route('home').'</link>'
            .'<description><![CDATA['.config('site.description').']]></description>'
            .'<language>fr</language>'
            .$items
            .'</channel></rss>';

        return response($xml, 200, ['Content-Type' => 'application/rss+xml; charset=UTF-8']);
    }

    public function sitemap()
    {
        $entries = collect([
            ['loc' => route('home'), 'lastmod' => now()->toIso8601String(), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => route('contact'), 'lastmod' => now()->toIso8601String(), 'priority' => '0.5', 'changefreq' => 'monthly'],
            ['loc' => route('jobs.index'), 'lastmod' => now()->toIso8601String(), 'priority' => '0.7', 'changefreq' => 'daily'],
            ['loc' => route('rubriques'), 'lastmod' => now()->toIso8601String(), 'priority' => '0.6', 'changefreq' => 'weekly'],
            ['loc' => route('legal.mentions'), 'lastmod' => now()->toIso8601String(), 'priority' => '0.3', 'changefreq' => 'monthly'],
            ['loc' => route('legal.confidentialite'), 'lastmod' => now()->toIso8601String(), 'priority' => '0.3', 'changefreq' => 'monthly'],
            ['loc' => route('legal.cgu'), 'lastmod' => now()->toIso8601String(), 'priority' => '0.3', 'changefreq' => 'monthly'],
        ])
            ->merge(Category::active()->get(['slug', 'updated_at'])->map(fn ($c) => [
                'loc' => route('category.show', $c->slug),
                'lastmod' => $c->updated_at?->toIso8601String() ?? now()->toIso8601String(),
                'priority' => '0.8',
                'changefreq' => 'weekly',
            ]))
            ->merge($this->publishedArticles()->get(['slug', 'updated_at'])->map(fn ($a) => [
                'loc' => route('article.show', $a->slug),
                'lastmod' => $a->updated_at?->toIso8601String() ?? now()->toIso8601String(),
                'priority' => '0.9',
                'changefreq' => 'daily',
            ]))
            ->merge(JobOffer::active()->get(['slug', 'updated_at'])->map(fn ($o) => [
                'loc' => route('jobs.show', $o->slug),
                'lastmod' => $o->updated_at?->toIso8601String() ?? now()->toIso8601String(),
                'priority' => '0.7',
                'changefreq' => 'daily',
            ]));

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'
            .$entries->unique('loc')->map(fn ($e) => '<url><loc>'.e($e['loc']).'</loc>'
                .'<lastmod>'.$e['lastmod'].'</lastmod>'
                .'<changefreq>'.$e['changefreq'].'</changefreq>'
                .'<priority>'.$e['priority'].'</priority></url>')->implode('')
            .'</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots()
    {
        return response(
            "User-agent: *\nDisallow:\n\nSitemap: ".route('sitemap')."\n",
            200,
            ['Content-Type' => 'text/plain; charset=UTF-8']
        );
    }

    public function legalMentions()
    {
        return $this->legal('mentions-legales');
    }

    public function legalConfidentialite()
    {
        return $this->legal('confidentialite');
    }

    public function legalCgu()
    {
        return $this->legal('cgu');
    }

    public function legal(string $page)
    {
        abort_unless(in_array($page, ['mentions-legales', 'confidentialite', 'cgu'], true), 404);

        return view('public.legal', [
            'page' => $page,
            'legalInfo' => [
                'publisher' => Setting::get('legal_publisher'),
                'director' => Setting::get('legal_director'),
                'address' => Setting::get('legal_address'),
                'host' => Setting::get('legal_host'),
                'email' => Setting::get('legal_email'),
            ],
        ]);
    }

    public function contact(Request $request)
    {
        $type = $request->query('type') === 'bug_report' ? 'bug_report' : 'contact';

        return view('public.contact', [
            'recaptchaSiteKey' => Setting::get('recaptcha_site_key'),
            'type' => $type,
            'contactInfo' => [
                'address' => Setting::get('contact_address'),
                'phone' => Setting::get('contact_phone'),
                'email' => Setting::get('contact_email'),
                'hours' => Setting::get('contact_hours'),
            ],
        ]);
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'type' => ['required', 'in:contact,bug_report'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        if ($recaptchaError = $this->verifyRecaptcha($request)) {
            return $recaptchaError;
        }

        $message = ContactMessage::create($data);

        $prefix = $data['type'] === 'bug_report' ? '🐛 Bug/Problème signalé' : 'Nouveau message';
        ModerationNotifier::alert('message', $prefix.' — '.$data['name'].' — '.$data['subject'], $data['message']);

        $successMessage = $data['type'] === 'bug_report'
            ? 'Votre signalement de bug ou problème a bien été envoyé. L\'équipe technique vous répondra si nécessaire.'
            : 'Votre message a bien été envoyé à la rédaction. Nous vous répondrons rapidement.';

        return back()->with('success', $successMessage);
    }

    public function jobSubmitForm()
    {
        return view('public.job-submit', [
            'types' => JobOffer::TYPES,
            'recaptchaSiteKey' => Setting::get('recaptcha_site_key'),
        ]);
    }

    public function jobSubmit(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'company' => ['required', 'string', 'max:160'],
            'location' => ['nullable', 'string', 'max:120'],
            'job_type' => ['required', 'in:'.implode(',', array_keys(JobOffer::TYPES))],
            'contract_type' => ['nullable', 'string', 'max:60'],
            'description' => ['required', 'string', 'max:20000'],
            'contact_email' => ['required', 'email', 'max:160'],
            'contact_url' => ['nullable', 'url', 'max:2048'],
            'deadline' => ['nullable', 'date', 'after_or_equal:today'],
        ]);

        if ($recaptchaError = $this->verifyRecaptcha($request)) {
            return $recaptchaError;
        }

        $offer = JobOffer::create($data + [
            'status' => 'pending',
            'is_active' => true,
        ]);

        ModerationNotifier::alert('offer', $offer->title.' — '.$offer->company, $offer->description);

        try {
            Mail::to($offer->contact_email)->send(new TransactionalMail(
                heading: 'Nous avons bien reçu votre offre',
                lines: [
                    'Bonjour,',
                    'Votre offre « '.$offer->title.' » ('.$offer->company.') a été transmise à la rédaction de '.config('site.name').' pour vérification.',
                    'Elle sera publiée sur la page Emplois & Stages après validation. Vous serez informé si des précisions sont nécessaires.',
                ],
                actionUrl: route('jobs.index'),
                actionText: 'Voir les offres',
            ));
        } catch (\Throwable) {
            // La soumission reste valide même si l'e-mail ne part pas.
        }

        return redirect()->route('jobs.index')->with('success', 'Votre offre a bien été envoyée. Elle sera publiée après validation par la rédaction.');
    }

    public function jobShow(Request $request, $slug)
    {
        $offer = JobOffer::active()->where('slug', $slug)->firstOrFail();

        $this->countUniqueView($request, 'job', $offer->id, fn () => $offer->increment('views_count'));

        $categories = Category::active()
            ->orderBy('order')
            ->orderBy('name')
            ->get();

        $relatedOffers = JobOffer::active()
            ->where('job_type', $offer->job_type)
            ->whereKeyNot($offer->getKey())
            ->orderByDesc('created_at')
            ->take(3)
            ->get();

        return view('public.job', compact('offer', 'categories', 'relatedOffers'));
    }

    private function verifyRecaptcha(Request $request)
    {
        if (! Setting::get('recaptcha_site_key')) {
            return null;
        }

        $request->validate(['g-recaptcha-response' => ['required', 'string']]);

        $verify = \Illuminate\Support\Facades\Http::asForm()->timeout(10)->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => Setting::get('recaptcha_secret_key'),
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip(),
        ]);

        if ($verify->json('success')) {
            return null;
        }

        return back()->withErrors(['g-recaptcha-response' => 'La vérification anti-spam a échoué. Veuillez réessayer.'])->withInput();
    }

    private function countUniqueView(Request $request, string $type, int $id, callable $increment): void
    {
        if (preg_match('/bot|crawl|spider|slurp|facebookexternal|whatsapp|telegram|preview|monitor/i', (string) $request->userAgent())) {
            return;
        }

        $user = $request->user();
        if ($user && $user->isAuthor()) {
            return;
        }

        $key = "viewed_{$type}_{$id}";
        if ($request->session()->get($key)) {
            return;
        }

        $request->session()->put($key, true);
        $increment();
    }

    private function publishedArticles()
    {
        return Article::query()
            ->where('status', 'published')
            ->where(function ($query) {
                $query->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    private function articleForFrontend(Article $article, array $likedArticleIds = []): array
    {
        $images = collect([
            $article->featured_image ? asset('storage/'.$article->featured_image) : null,
        ])->concat(
            $article->media
                ->where('collection_name', 'gallery')
                ->map(fn (Media $media) => $media->publicUrl())
        )->filter()->values();
        $videos = $article->media
            ->where('collection_name', 'video')
            ->map(fn (Media $media) => [
                'url' => $media->publicUrl(),
                'embedUrl' => $media->videoEmbedUrl(),
                'external' => $media->file_type === 'video/external',
            ])
            ->values();

        return [
            'id' => $article->id,
            'title' => $article->title,
            'slug' => $article->slug,
            'excerpt' => $article->excerpt ?: Str::limit(strip_tags($article->content), 180),
            'image' => $images->first(),
            'images' => $images,
            'video' => $videos->first(),
            'videos' => $videos,
            'category' => $article->category?->name ?? 'Actualité',
            'categoryUrl' => $article->category ? route('category.show', $article->category->slug) : null,
            'type' => $article->article_type ?? 'news',
            'country' => $article->country?->name,
            'url' => route('article.show', $article->slug),
            'likeUrl' => route('article.like', $article),
            'publishedAt' => ($article->published_at ?? $article->created_at)->toIso8601String(),
            'views' => (int) $article->views_count,
            'likes' => (int) $article->likes_count,
            'liked' => in_array($article->id, $likedArticleIds, true),
        ];
    }
}
