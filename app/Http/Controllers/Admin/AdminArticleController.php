<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminArticleController extends Controller
{
    public function index(): View
    {
        return view('admin.articles.index', [
            'articles' => Article::latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.articles.form', ['article' => new Article]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);
        $validated['slug'] = $this->uniqueSlug($validated['title']);
        $validated['image'] = $request->file('image')->storePublicly('articles', 'public');
        Article::create($validated);

        return redirect()->route('admin.articles.index')->with('status', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.form', compact('article'));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $validated = $this->validatedData($request, $article);
        $validated['slug'] = $this->uniqueSlug($validated['title'], $article);

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')->storePublicly('articles', 'public');
            $oldImage = $article->image;
            $validated['image'] = $newImage;
        }

        $article->update($validated);

        if (isset($oldImage)) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('admin.articles.index')->with('status', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $image = $article->image;
        $article->delete();
        Storage::disk('public')->delete($image);

        return redirect()->route('admin.articles.index')->with('status', 'Artikel berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Article $article = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'excerpt' => ['required', 'string', 'max:300'],
            'content' => ['required', 'string', 'min:20', 'max:20000'],
            'published_at' => ['nullable', 'date'],
            'image' => [$article ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
    }

    private function uniqueSlug(string $title, ?Article $article = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $suffix = 2;

        while (Article::where('slug', $slug)->when($article, fn ($query) => $query->whereKeyNot($article->id))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
