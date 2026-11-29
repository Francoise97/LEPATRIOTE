<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Support\AiClient;
use Illuminate\Console\Command;

class AiDraftNewsletter extends Command
{
    protected $signature = 'newsletter:ai-draft
                            {topic : Sujet ou angle de la newsletter}
                            {--articles=5 : Nombre d\'articles récents à inclure}
                            {--file= : Fichier de sortie (sinon affiché à l\'écran)}';

    protected $description = 'Génère un brouillon de newsletter par IA à partir des articles récents';

    public function handle(): int
    {
        if (! AiClient::isConfigured()) {
            $this->error('IA non configurée. Renseignez fournisseur + clé API dans Admin → Intégrations & API.');
            return self::FAILURE;
        }

        $articles = Article::where('status', 'published')
            ->with('category:id,name')
            ->latest('published_at')
            ->take((int) $this->option('articles'))
            ->get(['id', 'title', 'excerpt', 'content', 'category_id', 'published_at']);

        if ($articles->isEmpty()) {
            $this->error('Aucun article publié trouvé.');
            return self::FAILURE;
        }

        $digest = $articles->map(fn ($a) => sprintf(
            "- %s (%s) : %s\n  %s",
            $a->title,
            $a->category?->name ?? 'Actualité',
            $a->published_at?->format('d/m/Y') ?? '',
            \Illuminate\Support\Str::limit(strip_tags($a->excerpt ?: $a->content), 300),
        ))->implode("\n");

        $prompt = "Rédige une newsletter pour « ".config('site.name')." sur le thème : « ".$this->argument('topic')." »\n\n"
            ."Articles disponibles :\n".$digest."\n\n"
            ."Consignes :\n"
            ."- Français, ton journalistique dynamique mais professionnel\n"
            ."- Accroche d'ouverture percutante (2-3 phrases)\n"
            ."- Une courte synthèse par article (2-3 phrases), sans inventer d'informations\n"
            ."- Terminer par un appel à lire le site et à s'abonner\n"
            ."- Pas de HTML, texte simple avec sauts de ligne\n"
            ."- Longueur : 250-400 mots";

        try {
            $draft = AiClient::chat($prompt, 'Tu es le rédacteur en chef d\'un journal d\'information togolais.');
        } catch (\Throwable $e) {
            $this->error('Échec de la génération : '.$e->getMessage());
            return self::FAILURE;
        }

        if ($this->option('file')) {
            file_put_contents($this->option('file'), $draft);
            $this->info('Brouillon enregistré dans '.$this->option('file'));
        } else {
            $this->line($draft);
        }

        return self::SUCCESS;
    }
}
