<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        return view('news.index', [
            'articles' => Article::whereNotNull('published_at')
                ->whereDate('published_at', '<=', today())
                ->latest('published_at')
                ->paginate(9),
        ]);
    }

    public function show(string $slug): View
    {
        $article = Article::where('slug', $slug)
            ->whereNotNull('published_at')
            ->whereDate('published_at', '<=', today())
            ->firstOrFail();

        return view('news.show', compact('article'));
    }
}
