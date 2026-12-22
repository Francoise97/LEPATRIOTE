<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Article;
use App\Models\Category;
use App\Models\Country;
use App\Models\Media;
use App\Models\Tag;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $articles = Article::with(['category', 'author', 'country', 'tags'])
            ->when($request->filled('q'), fn ($query) => $query->where('title', 'like', '%'.$request->string('q')->limit(100).'%'))
            ->when($request->filled('status') && in_array($request->status, ['draft', 'published', 'scheduled'], true), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->category_id))
            ->when($request->filled('author_id'), fn ($query) => $query->where('author_id', $request->author_id))
            ->when($request->filled('date_from'), fn ($query) => $query->where('published_at', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn ($query) => $query->where('published_at', '<=', $request->date_to.' 23:59:59'))
            ->when($request->filled('tag'), fn ($query) => $query->whereHas('tags', fn ($q) => $q->where('name', 'like', '%'.$request->tag.'%')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::active()->orderBy('name')->get();
        $authors = User::whereIn('role', ['admin', 'editor'])->orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('admin.articles.index', [
            'articles' => $articles,
            'q' => $request->string('q')->toString(),
            'statusFilter' => $request->string('status')->toString(),
            'categories' => $categories,
            'authors' => $authors,
            'tags' => $tags,
            'selectedCategory' => $request->string('category_id')->toString(),
            'selectedAuthor' => $request->string('author_id')->toString(),
            'selectedTag' => $request->string('tag')->toString(),
            'dateFrom' => $request->string('date_from')->toString(),
            'dateTo' => $request->string('date_to')->toString(),
        ]);
    }

    public function create()
    {
        $categories = Category::all();
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        $tags = Tag::all();

        return view('admin.articles.create', compact('categories', 'countries', 'tags'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateArticle($request);

        $imagePath = null;
        if ($request->hasFile('featured_image')) {
            $imagePath = $this->storeOptimizedImage($request->file('featured_image'));
        }

        $article = Article::create([
            'title' => $validated['title'],
            'slug' => \Str::slug($validated['title']),
            'content' => $validated['content'],
            'excerpt' => $validated['excerpt'] ?? null,
            'source_url' => $validated['source_url'] ?? null,
            'category_id' => $validated['category_id'],
            'country_id' => $validated['country_id'] ?? null,
            'user_id' => auth()->id(),
            'featured_image' => $imagePath,
            'is_featured' => $validated['is_featured'] ?? false,
            'is_breaking' => $validated['is_breaking'] ?? false,
            'article_type' => $validated['article_type'] ?? 'news',
            'status' => $validated['status'],
            'published_at' => match ($validated['status']) {
                'published' => now(),
                'scheduled' => $validated['scheduled_for'] ?? now()->addHour(),
                default => null,
            },
        ]);

        if (isset($validated['tags'])) {
            $article->tags()->attach($validated['tags']);
        }

        $this->storeAttachments($article, $validated);
        ActivityLog::record('article.create', 'Article créé : '.$article->title);

        return redirect()->route('admin.articles.index')->with('success', 'Article créé avec succès');
    }

    public function edit(Article $article)
    {
        $article->load(['tags', 'media']);
        $categories = Category::all();
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        $tags = Tag::all();

        return view('admin.articles.edit', compact('article', 'categories', 'countries', 'tags'));
    }

    public function update(Request $request, Article $article)
    {
        $validated = $this->validateArticle($request);
        $removeMedia = $request->validate([
            'remove_media' => ['sometimes', 'array'],
            'remove_media.*' => ['integer'],
        ])['remove_media'] ?? [];
        $mediaToRemove = $article->media()->whereIn('id', $removeMedia)->get();

        if ($mediaToRemove->count() !== count(array_unique($removeMedia))) {
            throw ValidationException::withMessages([
                'remove_media' => 'Un ou plusieurs médias sélectionnés ne sont pas associés à cet article.',
            ]);
        }

        foreach ($mediaToRemove as $media) {
            if ($media->file_type !== 'video/external') {
                Storage::disk('public')->delete($media->file_path);
            }
            $media->delete();
        }

        $imagePath = $article->featured_image;
        if ($request->boolean('remove_featured_image') && $imagePath) {
            Storage::disk('public')->delete($imagePath);
            $imagePath = null;
        }
        if ($request->hasFile('featured_image')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $this->storeOptimizedImage($request->file('featured_image'));
        }

        $article->update([
            'title' => $validated['title'],
            'slug' => \Str::slug($validated['title']),
            'content' => $validated['content'],
            'excerpt' => $validated['excerpt'] ?? null,
            'source_url' => $validated['source_url'] ?? null,
            'category_id' => $validated['category_id'],
            'country_id' => $validated['country_id'] ?? null,
            'featured_image' => $imagePath,
            'is_featured' => $validated['is_featured'] ?? false,
            'is_breaking' => $validated['is_breaking'] ?? false,
            'article_type' => $validated['article_type'] ?? 'news',
            'status' => $validated['status'],
            'published_at' => match ($validated['status']) {
                'published' => $article->published_at ?? now(),
                'scheduled' => $validated['scheduled_for'] ?? $article->published_at ?? now()->addHour(),
                default => null,
            },
        ]);

        if (isset($validated['tags'])) {
            $article->tags()->sync($validated['tags']);
        }

        $this->storeAttachments($article, $validated);
        ActivityLog::record('article.update', 'Article modifié : '.$article->title);

        return redirect()->route('admin.articles.index')->with('success', 'Article mis à jour avec succès');
    }

    public function duplicate(Article $article)
    {
        $copy = $article->replicate();
        $copy->title = $article->title.' (copie)';
        $copy->slug = \Str::slug($copy->title).'-'.\Str::lower(\Str::random(6));
        $copy->status = 'draft';
        $copy->published_at = null;
        $copy->is_featured = false;
        $copy->is_breaking = false;
        $copy->views_count = 0;
        $copy->likes_count = 0;
        $copy->save();

        $copy->tags()->sync($article->tags->pluck('id'));

        foreach ($article->media as $media) {
            $mediaCopy = $media->replicate();
            $mediaCopy->article_id = $copy->id;
            $mediaCopy->save();
        }

        ActivityLog::record('article.duplicate', 'Article dupliqué : '.$article->title);

        return redirect()->route('admin.articles.edit', $copy)->with('success', 'Article dupliqué en brouillon.');
    }

    public function exportPdf(Article $article)
    {
        $pdf = Pdf::loadView('admin.articles.pdf', compact('article'))
            ->setPaper('a4')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isRemoteEnabled', true);

        return $pdf->download($article->slug.'.pdf');
    }

    public function destroy(Article $article)
    {
        if ($article->featured_image) {
            Storage::disk('public')->delete($article->featured_image);
        }
        foreach ($article->media as $media) {
            if ($media->file_type !== 'video/external') {
                Storage::disk('public')->delete($media->file_path);
            }
        }
        $article->media()->delete();
        $article->delete();
        ActivityLog::record('article.delete', 'Article supprimé : '.$article->title);

        return redirect()->route('admin.articles.index')->with('success', 'Article supprimé avec succès');
    }

    private function validateArticle(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'excerpt' => ['nullable', 'string'],
            'source_url' => ['nullable', 'url', 'max:2048'],
            'category_id' => ['required', 'exists:categories,id'],
            'country_id' => ['nullable', 'exists:countries,id'],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:8192'],
            'gallery_images' => ['sometimes', 'array', 'max:10'],
            'gallery_images.*' => ['image', 'mimes:jpg,jpeg,png,webp,gif', 'max:8192'],
            'video_files' => ['sometimes', 'array', 'max:3'],
            'video_files.*' => ['file', 'mimetypes:video/mp4,video/webm,video/quicktime,video/ogg', 'max:102400'],
            'video_urls' => ['sometimes', 'array', 'max:5'],
            'video_urls.*' => ['nullable', 'url', 'max:2048'],
            'documents' => ['sometimes', 'array', 'max:10'],
            'documents.*' => ['file', 'mimes:pdf', 'max:10240'],
            'is_featured' => ['boolean'],
            'is_breaking' => ['boolean'],
            'article_type' => ['nullable', 'in:news,opinion'],
            'status' => ['required', 'in:draft,published,scheduled'],
            'scheduled_for' => ['nullable', 'date'],
            'tags' => ['sometimes', 'array'],
            'tags.*' => ['exists:tags,id'],
        ]);

        $validator->after(function ($validator) use ($request) {
            $videoUrls = $request->input('video_urls', []);
            foreach (is_array($videoUrls) ? $videoUrls : [] as $index => $url) {
                if (is_string($url) && $url !== '' && ! $this->isSupportedVideoUrl($url)) {
                    $validator->errors()->add("video_urls.$index", 'Utilisez un lien YouTube ou Vimeo valide.');
                }
            }
        });

        return $validator->validate();
    }

    private function isSupportedVideoUrl(string $url): bool
    {
        $parts = parse_url($url);
        if (! is_array($parts)) {
            return false;
        }
        $host = strtolower($parts['host'] ?? '');

        if (in_array($host, ['youtu.be', 'youtube.com', 'www.youtube.com', 'm.youtube.com'], true)) {
            return (new Media([
                'file_type' => 'video/external',
                'file_path' => $url,
            ]))->videoEmbedUrl() !== null;
        }

        return in_array($host, ['vimeo.com', 'www.vimeo.com'], true)
            && (new Media([
                'file_type' => 'video/external',
                'file_path' => $url,
            ]))->videoEmbedUrl() !== null;
    }

    private function storeAttachments(Article $article, array $validated): void
    {
        foreach ($validated['gallery_images'] ?? [] as $file) {
            $this->storeUploadedMedia($article, $file, 'gallery');
        }

        foreach ($validated['video_files'] ?? [] as $file) {
            $this->storeUploadedMedia($article, $file, 'video');
        }

        foreach ($validated['documents'] ?? [] as $file) {
            $this->storeUploadedMedia($article, $file, 'document');
        }

        foreach (array_filter($validated['video_urls'] ?? []) as $url) {
            $article->media()->create([
                'file_name' => parse_url($url, PHP_URL_HOST) ?: 'Vidéo externe',
                'file_path' => $url,
                'file_type' => 'video/external',
                'file_size' => 0,
                'collection_name' => 'video',
            ]);
        }
    }

    private function storeUploadedMedia(Article $article, UploadedFile $file, string $collection): void
    {
        $path = $file->store('uploads/'.$collection, 'public');
        $this->compressStoredImage($path);

        $article->media()->create([
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => $file->getMimeType() ?: 'application/octet-stream',
            'file_size' => $file->getSize() ?: 0,
            'collection_name' => $collection,
        ]);
    }

    private function storeOptimizedImage(UploadedFile $file): string
    {
        $path = $file->store('uploads', 'public');
        $this->compressStoredImage($path);

        return $path;
    }

    private function compressStoredImage(string $path): void
    {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if (! in_array($ext, ['jpg', 'jpeg', 'png'])) {
            return;
        }

        $disk = Storage::disk('public');
        $optimized = \App\Support\ImageOptimizer::compress($disk->get($path), $ext === 'png' ? 'png' : 'jpg');
        if ($optimized !== null) {
            $disk->put($path, $optimized);
        }
    }
}
