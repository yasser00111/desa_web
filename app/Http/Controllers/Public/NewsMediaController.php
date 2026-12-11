<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Gallery;
use App\Models\GalleryCategory;
use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class NewsMediaController extends Controller
{
    public function newsIndex(Request $request): Response
    {
        $categorySlug = $request->input('kategori');
        $search = trim((string) $request->input('cari', ''));

        $query = News::with('category')
            ->where('status', 'published')
            ->orderByDesc('published_at');

        if ($categorySlug) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }
        if ($search !== '') {
            $query->where(fn ($q) => $q->where('title', 'like', "%{$search}%")->orWhere('excerpt', 'like', "%{$search}%"));
        }

        return Inertia::render('News/Index', [
            'newsList' => $query->paginate(9)->withQueryString(),
            'categories' => NewsCategory::orderBy('sort_order')->get(),
            'activeCategory' => $categorySlug,
            'searchQuery' => $search,
        ]);
    }

    public function newsShow(string $slug): Response
    {
        $article = News::with('category')->where('slug', $slug)->where('status', 'published')->firstOrFail();
        $article->increment('view_count');

        $related = News::with('category')
            ->where('id', '!=', $article->id)
            ->where('status', 'published')
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return Inertia::render('News/Show', [
            'article' => $article,
            'relatedNews' => $related,
        ]);
    }

    public function agendas(Request $request): Response
    {
        $month = $request->input('bulan', now()->format('Y-m'));

        return Inertia::render('News/Agendas', [
            'agendas' => Agenda::orderBy('event_date')->get(),
            'selectedMonth' => $month,
        ]);
    }

    public function gallery(Request $request): Response
    {
        $type = $request->input('tipe');
        $query = Gallery::with('category')->where('is_published', true)->orderByDesc('captured_at');
        if ($type && in_array($type, ['foto', 'video'], true)) {
            $query->where('media_type', $type);
        }

        return Inertia::render('Gallery/Index', [
            'items' => $query->get(),
            'categories' => GalleryCategory::all(),
            'activeType' => $type,
        ]);
    }
}
