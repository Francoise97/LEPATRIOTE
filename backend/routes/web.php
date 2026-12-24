<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdvertisementController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\BreakingNewsController;
use App\Http\Controllers\Admin\CalendarController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\EmailSettingsController;
use App\Http\Controllers\Admin\NewsSourceController;
use App\Http\Controllers\Admin\PronosticController;
use App\Http\Controllers\Admin\SitePreviewController;
use App\Http\Controllers\Admin\FooterLinkController;
use App\Http\Controllers\Admin\IntegrationSettingsController;
use App\Http\Controllers\Admin\JobOfferController;
use App\Http\Controllers\Admin\ModerationController;
use App\Http\Controllers\Admin\NewsletterController as NewsletterBroadcastController;
use App\Http\Controllers\Admin\SiteSettingsController;
use App\Http\Controllers\Admin\StatsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\Admin\NativeAdController;
use App\Http\Controllers\ArticleLikeController;
use App\Http\Controllers\ClassifiedAdController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CommentLikeController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/sitemap.xml', [PublicController::class, 'sitemap'])->name('sitemap');
Route::get('/feed.xml', [PublicController::class, 'feed'])->name('feed');
Route::get('/robots.txt', [PublicController::class, 'robots'])->name('robots');
Route::get('/article/{slug}', [PublicController::class, 'show'])->name('article.show');
Route::post('/article/{slug}/comment', [CommentController::class, 'store'])->name('article.comment');
Route::post('/article/{article}/like', [ArticleLikeController::class, 'toggle'])->middleware('throttle:30,1')->name('article.like');
Route::post('/comment/{id}/like', [CommentLikeController::class, 'toggle'])->middleware('throttle:30,1')->name('comment.like');
Route::post('/article/{id}/favorite', [FavoriteController::class, 'toggle'])->name('article.favorite');
Route::get('/article/{id}/favorite/check', [FavoriteController::class, 'check'])->name('article.favorite.check');
Route::get('/category/{slug}', [PublicController::class, 'category'])->name('category.show');
Route::get('/rubriques', [PublicController::class, 'rubriques'])->name('rubriques');
Route::get('/scores', [PublicController::class, 'scores'])->name('scores');
Route::get('/emplois', [PublicController::class, 'jobs'])->name('jobs.index');
Route::get('/emplois/soumettre', [PublicController::class, 'jobSubmitForm'])->name('jobs.submit');
Route::post('/emplois/soumettre', [PublicController::class, 'jobSubmit'])->name('jobs.submit.store');
Route::get('/emplois/{slug}', [PublicController::class, 'jobShow'])->name('jobs.show');
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');
Route::get('/newsletter/confirm/{token}', [NewsletterController::class, 'confirm'])->name('newsletter.confirm');
Route::get('/newsletter/unsubscribe/{token}', [NewsletterController::class, 'unsubscribe'])->name('newsletter.unsubscribe');
Route::get('/dons', [DonationController::class, 'index'])->name('donations.index');
Route::post('/dons', [DonationController::class, 'store'])->name('donations.store');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicController::class, 'contactStore'])->name('contact.store');
Route::get('/mentions-legales', [PublicController::class, 'legalMentions'])->name('legal.mentions');
Route::get('/confidentialite', [PublicController::class, 'legalConfidentialite'])->name('legal.confidentialite');
Route::get('/cgu', [PublicController::class, 'legalCgu'])->name('legal.cgu');

$adminPath = trim((string) config('app.admin_path', 'admin'), '/') ?: 'admin';

Route::get('/'.$adminPath, [AdminController::class, 'index'])
    ->middleware(['auth', 'editor', 'two-factor'])
    ->name('dashboard');

Route::get('/'.$adminPath.'/aide', [AdminController::class, 'help'])
    ->middleware(['auth', 'editor', 'two-factor'])
    ->name('admin.help');

Route::prefix($adminPath)->name('admin.')->middleware(['auth', 'two-factor'])->group(function () {
    Route::get('/preview', SitePreviewController::class)->name('preview');
    Route::get('/settings', [SiteSettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SiteSettingsController::class, 'update'])->name('settings.update');
    Route::get('/settings/export', [SiteSettingsController::class, 'export'])->name('settings.export');
    Route::post('/settings/import', [SiteSettingsController::class, 'import'])->name('settings.import');
    Route::put('/breaking-news/label', [BreakingNewsController::class, 'updateLabel'])->name('breaking-news.label');
    Route::resource('breaking-news', BreakingNewsController::class)
        ->parameters(['breaking-news' => 'breakingNews'])
        ->except(['show']);
    Route::resource('advertisements', AdvertisementController::class)->except(['show']);
    Route::post('/sources/{source}/import', [NewsSourceController::class, 'import'])->name('sources.import');
    Route::resource('sources', NewsSourceController::class)->except(['show']);

    Route::prefix('articles')->name('articles.')->middleware('editor')->group(function () {
        Route::get('/', [ArticleController::class, 'index'])->name('index');
        Route::get('/create', [ArticleController::class, 'create'])->name('create');
        Route::post('/', [ArticleController::class, 'store'])->name('store');
        Route::get('/{article}/edit', [ArticleController::class, 'edit'])->name('edit');
        Route::put('/{article}', [ArticleController::class, 'update'])->name('update');
        Route::delete('/{article}', [ArticleController::class, 'destroy'])->name('destroy');
        Route::post('/{article}/duplicate', [ArticleController::class, 'duplicate'])->name('duplicate');
        Route::get('/{article}/export-pdf', [ArticleController::class, 'exportPdf'])->name('export-pdf');
    });

    Route::prefix('categories')->name('categories.')->middleware('editor')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::get('/create', [CategoryController::class, 'create'])->name('create');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
        Route::get('/{category}/edit', [CategoryController::class, 'edit'])->name('edit');
        Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');
    });

    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');
    Route::get('/stats', [StatsController::class, 'index'])->name('stats');

    Route::resource('users', UserController::class)->except(['show']);
    Route::get('/moderation', [ModerationController::class, 'index'])->name('moderation.index');
    Route::post('/moderation/comments/{comment}/approve', [ModerationController::class, 'approveComment'])->name('moderation.comments.approve');
    Route::post('/moderation/comments/{comment}/reject', [ModerationController::class, 'rejectComment'])->name('moderation.comments.reject');
    Route::post('/moderation/comments/{comment}/reply', [ModerationController::class, 'replyComment'])->name('moderation.comments.reply');
    Route::post('/moderation/messages/{message}/read', [ModerationController::class, 'markMessageRead'])->name('moderation.messages.read');
    Route::post('/moderation/messages/{message}/unread', [ModerationController::class, 'markMessageUnread'])->name('moderation.messages.unread');
    Route::post('/moderation/messages/{message}', [ModerationController::class, 'destroyMessage'])->name('moderation.messages.destroy');
    Route::post('/moderation/comments/bulk', [ModerationController::class, 'bulkComments'])->name('moderation.comments.bulk');
    Route::post('/moderation/offers/bulk', [ModerationController::class, 'bulkOffers'])->name('moderation.offers.bulk');
    Route::post('/moderation/offers/{job}/message', [ModerationController::class, 'messageOffer'])->name('moderation.offers.message');
    Route::post('/jobs/{job}/publish', [JobOfferController::class, 'publish'])->name('jobs.publish');
    Route::resource('jobs', JobOfferController::class)->except(['show']);
    Route::get('/jobs-export', [JobOfferController::class, 'export'])->name('jobs.export');

    Route::prefix('subscriptions')->name('subscriptions.')->group(function () {
        Route::get('/', [SubscriptionController::class, 'index'])->name('index');
        Route::get('/plans', [SubscriptionController::class, 'plans'])->name('plans');
        Route::post('/plans', [SubscriptionController::class, 'storePlan'])->name('plans.store');
        Route::put('/plans/{plan}', [SubscriptionController::class, 'updatePlan'])->name('plans.update');
        Route::post('/{subscription}/status', [SubscriptionController::class, 'updateStatus'])->name('status');
    });

    Route::prefix('donations')->name('donations.')->group(function () {
        Route::get('/', [DonationController::class, 'adminIndex'])->name('index');
        Route::post('/{donation}/status', [DonationController::class, 'adminUpdateStatus'])->name('status');
    });



    Route::resource('native-ads', NativeAdController::class)->except(['show']);
    Route::get('/native-ads/{nativeAd}/click', [NativeAdController::class, 'trackClick'])->name('native-ads.click');

    Route::get('/newsletter', [NewsletterBroadcastController::class, 'index'])->name('newsletter.index');
    Route::get('/newsletter/export', [NewsletterBroadcastController::class, 'export'])->name('newsletter.export');
    Route::post('/newsletter/send', [NewsletterBroadcastController::class, 'send'])->name('newsletter.send');
    Route::post('/newsletter/ai-draft', [NewsletterBroadcastController::class, 'aiDraft'])->name('newsletter.ai-draft');
    Route::resource('pronostics', PronosticController::class)->except(['show']);
    Route::resource('footer-links', FooterLinkController::class)->except(['show']);
    Route::get('/emails', [EmailSettingsController::class, 'edit'])->name('emails.edit');
    Route::put('/emails', [EmailSettingsController::class, 'update'])->name('emails.update');
    Route::post('/emails/test', [EmailSettingsController::class, 'test'])->name('emails.test');
    Route::get('/integrations', [IntegrationSettingsController::class, 'edit'])->name('integrations.edit');
    Route::put('/integrations', [IntegrationSettingsController::class, 'update'])->name('integrations.update');
    Route::get('/integrations/export', [IntegrationSettingsController::class, 'export'])->name('integrations.export');
    Route::post('/integrations/import', [IntegrationSettingsController::class, 'import'])->name('integrations.import');
});

// Route ads.txt pour validation AdSense
Route::get('/ads.txt', function () {
    $adsTxt = \App\Models\Setting::get('adsense_ads_txt', '');
    if (empty($adsTxt)) {
        abort(404);
    }
    return response($adsTxt)->header('Content-Type', 'text/plain');
});

// API pour les publicités (utilisée par React)
Route::get('/api/advertisements/{placement}', function ($placement) {
    $validPlacements = ['top_banner', 'in_article', 'post_article', 'home', 'sidebar', 'footer'];
    
    if (!in_array($placement, $validPlacements, true)) {
        return response()->json(['ads' => [], 'ad' => null], 404);
    }

    $ads = \App\Models\Advertisement::currentlyVisible()
        ->byPlacement($placement)
        ->orderBy('sort_order')
        ->latest()
        ->get()
        ->map(fn ($ad) => [
            'id' => $ad->id,
            'title' => $ad->title,
            'image' => asset('storage/' . $ad->image_path),
            'target_url' => $ad->target_url,
            'placement' => $ad->placement,
            'rotation_interval' => $ad->rotation_interval,
            'after_paragraph' => $ad->after_paragraph,
        ]);

    // Pour in_article, retourner une seule publicité
    if ($placement === 'in_article') {
        return response()->json([
            'ad' => $ads->first(),
        ]);
    }

    // Pour les autres emplacements, retourner toutes les publicités actives
    return response()->json([
        'ads' => $ads->values(),
    ]);
});

// API pour le tracking des impressions
Route::post('/api/advertisements/{advertisement}/impression', function (\App\Models\Advertisement $advertisement) {
    $advertisement->incrementImpressions();
    return response()->json(['success' => true]);
});

// API pour le tracking des clics
Route::post('/api/advertisements/{advertisement}/click', function (\App\Models\Advertisement $advertisement) {
    $advertisement->incrementClicks();
    return response()->json(['success' => true, 'url' => $advertisement->target_url]);
});

// API pour les publicités natives (utilisée par React)
Route::get('/api/native-ads/{position}', function ($position) {
    $ad = \App\Models\NativeAd::active()
        ->where('position', $position)
        ->inRandomOrder()
        ->first();

    return response()->json($ad);
});

// Route publique pour tracker les clics et rediriger (sans authentification)
Route::get('/pub/native-ads/{id}/click', function ($id) {
    $ad = \App\Models\NativeAd::findOrFail($id);
    $ad->incrementClicks();
    return redirect($ad->link);
})->name('native-ads.public-click');

// API pour AdSense (utilisée par React)
Route::get('/api/adsense/{position}', function ($position) {
    $enabled = \App\Models\Setting::get('adsense_enabled', '0') === '1';
    $code = '';

    if ($enabled) {
        switch ($position) {
            case 'header':
                $code = htmlspecialchars_decode(\App\Models\Setting::get('adsense_header_ad', ''), ENT_QUOTES);
                break;
            case 'article':
                $code = htmlspecialchars_decode(\App\Models\Setting::get('adsense_article_ad', ''), ENT_QUOTES);
                break;
            case 'sidebar':
                $code = htmlspecialchars_decode(\App\Models\Setting::get('adsense_sidebar_ad', ''), ENT_QUOTES);
                break;
            case 'footer':
                $code = htmlspecialchars_decode(\App\Models\Setting::get('adsense_footer_ad', ''), ENT_QUOTES);
                break;
            case 'global':
                $code = htmlspecialchars_decode(\App\Models\Setting::get('adsense_global_code', ''), ENT_QUOTES);
                break;
            default:
                $code = '';
        }
    }

    return response()->json([
        'enabled' => $enabled,
        'code' => $code,
    ]);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/two-factor', [\App\Http\Controllers\TwoFactorController::class, 'challenge'])->name('two-factor.challenge');
    Route::post('/two-factor', [\App\Http\Controllers\TwoFactorController::class, 'verify'])->middleware('throttle:10,1')->name('two-factor.verify');
    Route::get('/profile/2fa', [\App\Http\Controllers\TwoFactorController::class, 'setup'])->name('two-factor.setup');
    Route::post('/profile/2fa/generate', [\App\Http\Controllers\TwoFactorController::class, 'generate'])->name('two-factor.generate');
    Route::post('/profile/2fa/enable', [\App\Http\Controllers\TwoFactorController::class, 'enable'])->middleware('throttle:10,1')->name('two-factor.enable');
    Route::post('/profile/2fa/disable', [\App\Http\Controllers\TwoFactorController::class, 'disable'])->name('two-factor.disable');
});

require __DIR__.'/auth.php';
