<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArticleRequest;
use App\Models\Article;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function __construct(private readonly ImageUploadService $imageUploadService) {}

    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();

        $articles = Article::query()
            ->when($search !== '', fn ($query) => $query->where('title', 'like', '%'.$search.'%'))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.articles.index', [
            'articles' => $articles,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.articles.create');
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $data = $this->prepareArticleData($request);
        $data['image'] = $this->imageUploadService->replace(
            $request->file('image'),
            'articles',
            null,
            'images/tentang.jpg'
        );

        Article::create($data);

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.edit', [
            'article' => $article,
        ]);
    }

    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        $data = $this->prepareArticleData($request, $article);
        $data['image'] = $this->imageUploadService->replace(
            $request->file('image'),
            'articles',
            $article->image,
            'images/tentang.jpg'
        );

        $article->update($data);

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $this->imageUploadService->delete($article->image);
        $article->delete();

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareArticleData(ArticleRequest $request, ?Article $article = null): array
    {
        $data = $request->safe()->except('image');
        $isPublished = $request->boolean('is_published');

        $baseSlug = Str::slug(($data['slug'] ?? '') ?: $data['title']);
        $data['slug'] = $this->uniqueSlug($baseSlug !== '' ? $baseSlug : 'artikel', $article?->id);
        $data['excerpt'] = ($data['excerpt'] ?? '') ?: Str::limit(strip_tags($data['content']), 140);
        $data['is_published'] = $isPublished;
        $data['published_at'] = $isPublished ? (($data['published_at'] ?? null) ?? $article?->published_at ?? now()) : null;

        return $data;
    }

    private function uniqueSlug(string $baseSlug, ?int $ignoreId = null): string
    {
        $slug = $baseSlug;
        $counter = 2;

        while (
            Article::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
