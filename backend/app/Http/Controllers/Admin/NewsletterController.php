<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\NewsletterBroadcast;
use App\Models\ActivityLog;
use App\Models\Newsletter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class NewsletterController extends Controller
{
    public function index()
    {
        return view('admin.newsletter.index', [
            'subscribersCount' => Newsletter::where('status', 'active')->whereNotNull('confirmed_at')->count(),
            'pendingCount' => Newsletter::where('status', 'active')->whereNull('confirmed_at')->count(),
            'recentSubscribers' => Newsletter::latest()->take(10)->get(),
        ]);
    }

    public function aiDraft(Request $request)
    {
        $data = $request->validate(['topic' => ['required', 'string', 'max:200']]);

        if (! \App\Support\AiClient::isConfigured()) {
            return response()->json(['error' => 'IA non configurée — renseignez la clé dans Admin → Intégrations & API.'], 422);
        }

        $articles = \App\Models\Article::where('status', 'published')
            ->with('category:id,name')
            ->latest('published_at')
            ->take(6)
            ->get(['id', 'title', 'excerpt', 'content', 'category_id', 'published_at']);

        if ($articles->isEmpty()) {
            return response()->json(['error' => 'Aucun article publié pour alimenter la newsletter.'], 422);
        }

        $digest = $articles->map(fn ($a) => sprintf(
            "- %s (%s) : %s",
            $a->title,
            $a->category?->name ?? 'Actualité',
            \Illuminate\Support\Str::limit(strip_tags($a->excerpt ?: $a->content), 250),
        ))->implode("\n");

        $prompt = "Rédige une newsletter pour « ".config('site.name')." sur le thème : « ".$data['topic']." »\n\n"
            ."Articles disponibles :\n".$digest."\n\n"
            ."Réponds EXACTEMENT dans ce format :\n"
            ."===SUJET===\n"
            ."(objet de l'email, max 80 caractères, percutant)\n"
            ."===CORPS===\n"
            ."(corps en texte simple : accroche 2-3 phrases, une synthèse de 2-3 phrases par article sans inventer, appel final à lire le site)\n\n"
            ."Ton : journalistique dynamique et professionnel. Français. 250-400 mots.";

        try {
            $result = \App\Support\AiClient::chat($prompt, 'Tu es le rédacteur en chef d\'un journal d\'information togolais.');
        } catch (\Throwable $e) {
            return response()->json(['error' => 'Échec IA : '.$e->getMessage()], 502);
        }

        if (preg_match('/===SUJET===\s*(.*?)\s*===CORPS===\s*(.*)/s', $result, $m)) {
            return response()->json(['subject' => trim($m[1]), 'body' => trim($m[2])]);
        }

        return response()->json(['subject' => \Illuminate\Support\Str::limit($data['topic'], 80), 'body' => trim($result)]);
    }

    public function export()
    {
        $subscribers = Newsletter::orderBy('email')->get();

        return response()->streamDownload(function () use ($subscribers) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, ['Email', 'Statut', 'Confirmé le', 'Inscrit le', 'Désinscrit le'], ';');
            foreach ($subscribers as $subscriber) {
                fputcsv($out, [
                    $subscriber->email,
                    $subscriber->status,
                    $subscriber->confirmed_at?->format('Y-m-d H:i'),
                    $subscriber->subscribed_at?->format('Y-m-d H:i'),
                    $subscriber->unsubscribed_at?->format('Y-m-d H:i'),
                ], ';');
            }
            fclose($out);
        }, 'abonnes-newsletter-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:160'],
            'body' => ['required', 'string', 'max:50000'],
        ]);

        $bodyHtml = nl2br(e($data['body']));
        $count = 0;

        Newsletter::where('status', 'active')->whereNotNull('confirmed_at')->chunk(100, function ($subscribers) use ($data, $bodyHtml, &$count) {
            foreach ($subscribers as $subscriber) {
                try {
                    Mail::to($subscriber->email)->send(new NewsletterBroadcast(
                        $data['subject'],
                        $bodyHtml,
                        $subscriber->token ? route('newsletter.unsubscribe', $subscriber->token) : null,
                    ));
                    $count++;
                } catch (\Throwable $e) {
                    // Logger l'erreur pour déboguer
                    \Illuminate\Support\Facades\Log::error('Newsletter error for ' . $subscriber->email . ': ' . $e->getMessage());
                    throw $e; // Afficher l'erreur au lieu de la masquer
                }
            }
        });

        ActivityLog::record('newsletter.send', 'Newsletter envoyée à '.$count.' abonné(s) : '.$data['subject']);

        return back()->with('success', "Newsletter envoyée à {$count} abonné(s).");
    }
}
