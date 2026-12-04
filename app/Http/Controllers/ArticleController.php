<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with(['category', 'tags'])->latest()->get();

        return view('articles.index', compact('articles'));
    }

    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();

        return view('articles.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $imgPath = null;
        if ($request->hasFile('img')) {
            $imgPath = $request->file('img')->store('articles', 'public');
        }

        $article = Article::create([
            'title'       => $request->input('title'),
            'author'      => $request->input('author'),
            'content'     => $request->input('content'),
            'img'         => $imgPath,
            'category_id' => $request->input('category_id'),
        ]);

        $tags = $request->input('tags', []);
        if (!empty($tags)) {
            $article->tags()->attach($tags);
        }

        return redirect()
            ->route('articles.index')
            ->with('success', 'Pianta / articolo botanico aggiunto con successo!');
    }

    public function show(Article $article)
    {
        $article->load(['category', 'tags']);

        return view('articles.show', compact('article'));
    }

    public function edit(Article $article)
    {
        $categories = Category::all();
        $tags = Tag::all();

        return view('articles.edit', compact('article', 'categories', 'tags'));
    }

    public function update(Request $request, Article $article)
    {
        $article->update([
            'title'       => $request->input('title'),
            'author'      => $request->input('author'),
            'content'     => $request->input('content'),
            'category_id' => $request->input('category_id'),
        ]);

        if ($request->hasFile('img')) {
            if ($article->img) {
                Storage::disk('public')->delete($article->img);
            }

            $article->update([
                'img' => $request->file('img')->store('articles', 'public'),
            ]);
        }

        $tags = $request->input('tags', []);
        $article->tags()->sync($tags);

        return redirect()
            ->route('articles.show', compact('article'))
            ->with('success', 'Articolo botanico modificato con successo!');
    }

    public function destroy(Article $article)
    {
        if ($article->img) {
            Storage::disk('public')->delete($article->img);
        }

        $article->tags()->detach();
        $article->delete();

        return redirect()
            ->route('articles.index')
            ->with('success', 'Articolo botanico eliminato con successo!');
    }
}