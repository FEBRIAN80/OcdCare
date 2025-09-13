<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::where('is_published', true)
            ->orderBy('created_at', 'desc')
            ->paginate(9);
            
        return view('articles.index', compact('articles'));
    }

    public function show(Article $article)
    {
        if (!$article->is_published && !auth()->user()->isAdmin()) {
            abort(404);
        }
        
        return view('articles.show', compact('article'));
    }

    public function adminIndex()
    {
        $this->authorize('admin', User::class);
        
        $articles = Article::orderBy('created_at', 'desc')->paginate(10);
        
        return view('admin.articles.index', compact('articles'));
    }

    public function adminCreate()
    {
        $this->authorize('admin', User::class);
        
        return view('admin.articles.create');
    }

    public function adminStore(Request $request)
    {
        $this->authorize('admin', User::class);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'required|string|max:500',
            'content' => 'required|string',
            'category' => 'required|in:ocd_info,anxiety_management,motivational,treatment_options,personal_stories',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_published' => 'boolean'
        ]);

        if ($request->hasFile('featured_image')) {
            $path = $request->file('featured_image')->store('articles', 'public');
            $validated['featured_image'] = $path;
        }

        Article::create($validated);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dibuat.');
    }

    public function adminEdit(Article $article)
    {
        $this->authorize('admin', User::class);
        
        return view('admin.articles.edit', compact('article'));
    }

    public function adminUpdate(Request $request, Article $article)
    {
        $this->authorize('admin', User::class);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'required|string|max:500',
            'content' => 'required|string',
            'category' => 'required|in:ocd_info,anxiety_management,motivational,treatment_options,personal_stories',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_published' => 'boolean'
        ]);

        if ($request->hasFile('featured_image')) {
            $path = $request->file('featured_image')->store('articles', 'public');
            $validated['featured_image'] = $path;
        }

        $article->update($validated);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function adminDestroy(Article $article)
    {
        $this->authorize('admin', User::class);
        
        $article->delete();

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }
}